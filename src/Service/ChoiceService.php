<?php
/**
 ***********************************************************************************************
 * Beitrittserklärung – Auswahl der Mitgliedschaft und zusätzlicher Verbände
 *
 * @copyright The Admidio Team
 * @see https://www.admidio.org/
 * @license https://www.gnu.org/licenses/gpl-2.0.html GNU General Public License v2.0 only
 ***********************************************************************************************
 */
namespace AdmidioPlugin\DeclarationOfMembership\Service;

if (!defined('ADMIDIO_PATH')) {
    exit('This page may not be called directly!');
}

use Admidio\Hooks\Hooks;
use Admidio\Infrastructure\Exception;
use Admidio\Infrastructure\Utils\StringUtils;

/**
 * Ein anderes Plugin kann im Antrag Mitgliedschaften mit Preisen und zusätzliche Verbände zur Auswahl stellen. Die
 * Auswahl steht bis zur Entscheidung im Verlauf der Anträge. Bei der Aufnahme bestätigt oder ändert sie der Verein,
 * erst danach bekommt sie das andere Plugin. Ohne ein solches Plugin gibt es keine Auswahl.
 */
final class ChoiceService
{
    /**
     * Hook (Resolver): Was kann im Antrag gewählt werden? Argument: ID der Organisation.
     * Antwort: Liste von Gruppen mit id, title, text, required, consent (die Wahl ist zugleich eine Einwilligung),
     * related_title, number_label, number_required und options. Eine Option hat nach ihrer ID die Werte name, price, text,
     * age_from, age_to, age_date (Y-m-d, Stichtag für das Alter, ohne Angabe heute), related (Angaben zu einer weiteren Person nötig), related_optional (Angaben zu ihr möglich) und proof (Nachweis nötig). Alles ist reiner Text.
     */
    public const HOOK_CHOICES = 'declarationofmembership_choices';

    /**
     * Hook (Resolver): Hinweis für die Genehmiger, ob der im Antrag genannte Zahler bekannt ist.
     * Argumente: ID der Organisation, Mitgliedsnummer, Nachname, Vorname. Antwort: reiner Text.
     */
    public const HOOK_PAYER_HINT = 'declarationofmembership_payer_hint';

    /** ID der Gruppe mit der Mitgliedschaft im Verein; bei ihr ist die weitere Person der Beitragszahler */
    public const CLUB = 'club';

    /** Angaben zur weiteren Person und ihre größte Länge */
    private const RELATED = array('last_name' => 100, 'first_name' => 100, 'number' => 50);

    /** @var array<string,array<string,mixed>>|null */
    private ?array $groups = null;

    /**
     * @param bool $enabled Ist das Antragsverfahren eingeschaltet? Ohne Antrag gibt es keine Aufnahme.
     */
    public function __construct(private readonly bool $enabled)
    {
    }

    /**
     * @return array<string,array<string,mixed>> Gruppen nach ihrer ID, leer = keine Auswahl anzeigen
     */
    public function getGroups(): array
    {
        global $gCurrentOrgId, $gLogger;

        if ($this->groups !== null) {
            return $this->groups;
        }

        $this->groups = array();
        try {
            $groups = $this->enabled ? Hooks::resolve(self::HOOK_CHOICES, null, (int) $gCurrentOrgId) : null;
        } catch (\Throwable $e) {
            // das Formular muss auch mit einem fehlerhaften anderen Plugin benutzbar bleiben
            $gLogger->warning('DeclarationOfMembership: choices could not be read: ' . $e->getMessage());
            return $this->groups;
        }
        foreach (is_array($groups) ? $groups : array() as $group) {
            // die IDs stehen in den Namen der Felder
            if (is_array($group) && preg_match('/^[a-zA-Z0-9-]+$/', (string) ($group['id'] ?? '')) && !empty($group['options'])) {
                $this->groups[(string) $group['id']] = $group;
            }
        }

        return $this->groups;
    }

    /**
     * @param string $groupId ID der Gruppe
     * @param string $key Name der Angabe: on, option, last_name, first_name, number oder proven
     * @return string Name des Eingabefelds
     */
    public static function fieldName(string $groupId, string $key): string
    {
        return 'pdm_choice_' . $groupId . '_' . $key;
    }

    /**
     * Prüft die Auswahl des Antragstellers.
     *
     * @param array<string,mixed> $values gesendete Werte
     * @param string $date Tag des Antrags (Y-m-d), gilt als Datum einer Einwilligung
     * @param string $birthday Geburtsdatum (Y-m-d), wenn das Alter passen muss; leer = nicht prüfen
     * @return array<string,array<string,mixed>> gewählte Optionen nach ID der Gruppe
     * @throws Exception wenn eine Angabe fehlt oder ungültig ist
     */
    public function readApplication(array $values, string $date, string $birthday = ''): array
    {
        global $gL10n, $gSettingsManager;

        $choices = array();
        foreach ($this->getGroups() as $id => $group) {
            if (empty($group['required']) && (string) self::text($values, $id, 'on', 1) !== '1') {
                continue;
            }
            $choice = $this->readOption($values, $id, $group);
            if ($choice === null) {
                throw new Exception('SYS_FIELD_EMPTY', array(htmlspecialchars((string) $group['title'], ENT_QUOTES, 'UTF-8')));
            }
            $option = $group['options'][$choice['option']];
            if (self::isOutsideAge($option, $birthday) && self::hasOptionForAge($group, $birthday)) {
                throw new Exception('PLG_DECLARATION_OF_MEMBERSHIP_AGE_REFUSED', array(
                    htmlspecialchars($choice['name'], ENT_QUOTES, 'UTF-8'),
                    (new \DateTime(self::ageDate($option)))->format($gSettingsManager->getString('system_date'))
                ));
            }
            // freiwillige Angaben sind ganz oder gar nicht auszufüllen
            if ($choice['related'] || $choice['last_name'] . $choice['first_name'] . $choice['number'] !== '') {
                foreach (array('last_name' => $gL10n->get('SYS_LASTNAME'), 'first_name' => $gL10n->get('SYS_FIRSTNAME'), 'number' => (string) $group['number_label']) as $key => $label) {
                    if ($choice[$key] === '' && ($key !== 'number' || !empty($group['number_required']))) {
                        throw new Exception('SYS_FIELD_EMPTY', array(htmlspecialchars($group['related_title'] . ' ' . $label, ENT_QUOTES, 'UTF-8')));
                    }
                }
            }
            if (!empty($group['consent'])) {
                $choice['consent_date'] = $date;
                $choice['consent_text'] = (string) $group['text'];
            }
            $choices[$id] = $choice;
        }

        return $choices;
    }

    /**
     * Prüft, was der Verein bei der Aufnahme bestätigt. Eine Einwilligung kann nur der Antragsteller geben, deshalb
     * bleibt sie, wie sie im Antrag steht.
     *
     * @param array<string,mixed> $values gesendete Werte
     * @param array<string,array<string,mixed>> $applied Auswahl aus dem Antrag
     * @param string $payerUuid gewählter Beitragszahler, leer = zahlt selbst
     * @return array<string,array<string,mixed>> bestätigte Optionen nach ID der Gruppe
     * @throws Exception wenn eine Angabe fehlt oder ungültig ist
     */
    public function readConfirmation(array $values, array $applied, string $payerUuid): array
    {
        $choices = array();
        foreach ($this->getGroups() as $id => $group) {
            $choice = $this->readOption($values, $id, $group);
            if ($choice === null) {
                if (!empty($group['required'])) {
                    throw new Exception('SYS_FIELD_EMPTY', array(htmlspecialchars((string) $group['title'], ENT_QUOTES, 'UTF-8')));
                }
                continue;
            }
            if ($id === self::CLUB && $choice['related'] && $payerUuid === '') {
                throw new Exception('PLG_DECLARATION_OF_MEMBERSHIP_PAYER_REQUIRED');
            }
            $choice['proven'] = (string) self::text($values, $id, 'proven', 1) === '1';
            $choice['consent_date'] = (string) ($applied[$id]['consent_date'] ?? '');
            $choice['consent_text'] = (string) ($applied[$id]['consent_text'] ?? '');
            $choices[$id] = $choice;
        }

        return $choices;
    }

    /**
     * Kurze Beschreibung der Auswahl für die Antragsliste, als reiner Text
     *
     * @param array<string,array<string,mixed>> $choices
     * @return array<int,string>
     */
    public static function describe(array $choices): array
    {
        return array_values(array_map(static function (array $choice): string {
            $person = trim(($choice['last_name'] ?? '') . ', ' . ($choice['first_name'] ?? ''), ', ');
            $related = implode(', ', array_filter(array($person, (string) ($choice['number'] ?? '')), 'strlen'));
            return ($choice['title'] ?? '') . ': ' . ($choice['name'] ?? '') . ($related !== '' ? ' (' . $related . ')' : '');
        }, $choices));
    }

    /**
     * @param array<string,mixed> $choice Auswahl aus einem Antrag zur Gruppe des Vereins
     * @return string Hinweis, ob der genannte Zahler bekannt ist, als reiner Text; leer ohne Angabe
     */
    public function getPayerHint(array $choice): string
    {
        global $gCurrentOrgId, $gLogger;

        if (($choice['last_name'] ?? '') === '') {
            return '';
        }
        try {
            return (string) Hooks::resolve(self::HOOK_PAYER_HINT, '', (int) $gCurrentOrgId, (string) $choice['number'], (string) $choice['last_name'], (string) $choice['first_name']);
        } catch (\Throwable $e) {
            $gLogger->warning('DeclarationOfMembership: payer could not be looked up: ' . $e->getMessage());
            return '';
        }
    }

    /**
     * @param array<string,mixed> $option Option einer Gruppe
     * @param string $birthday Geburtsdatum (Y-m-d), leer = unbekannt
     * @return bool **true**, wenn das Alter am Stichtag außerhalb der Altersgrenzen liegt
     */
    public static function isOutsideAge(array $option, string $birthday): bool
    {
        $date = \DateTime::createFromFormat('!Y-m-d', $birthday);
        if ($date === false) {
            return false;
        }
        $reference = new \DateTime(self::ageDate($option));
        // wer erst nach dem Stichtag geboren ist, gilt als 0 Jahre alt
        $age = $date > $reference ? 0 : $date->diff($reference)->y;

        return (($option['age_from'] ?? null) !== null && $age < (int) $option['age_from'])
            || (($option['age_to'] ?? null) !== null && $age > (int) $option['age_to']);
    }

    /**
     * @param array<string,mixed> $group Gruppe von Optionen
     * @param string $birthday Geburtsdatum (Y-m-d)
     * @return bool **true**, wenn es eine passende Option gibt; sonst könnte niemand in diesem Alter einen Antrag stellen
     */
    private static function hasOptionForAge(array $group, string $birthday): bool
    {
        foreach ($group['options'] as $option) {
            if (!self::isOutsideAge($option, $birthday)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param array<string,mixed> $option Option einer Gruppe
     * @return string Tag, an dem das Alter zählt (Y-m-d)
     */
    private static function ageDate(array $option): string
    {
        $date = (string) ($option['age_date'] ?? '');

        return preg_match('/^\d{4}-\d{2}-\d{2}$/D', $date) ? $date : DATE_NOW;
    }

    /**
     * @param array<string,mixed> $option Option einer Gruppe
     * @return bool **true**, wenn zu der Option eine weitere Person gehören muss oder kann
     */
    public static function canHaveRelated(array $option): bool
    {
        return !empty($option['related']) || !empty($option['related_optional']);
    }

    /**
     * Liest eine Gruppe. Name und Preis werden mitgespeichert, damit der Antrag auch nach einer Änderung verständlich bleibt.
     *
     * @param array<string,mixed> $values gesendete Werte
     * @param string $id ID der Gruppe
     * @param array<string,mixed> $group
     * @return array<string,mixed>|null null, wenn nichts gewählt ist
     * @throws Exception wenn es die gewählte Option nicht gibt
     */
    private function readOption(array $values, string $id, array $group): ?array
    {
        $optionId = self::text($values, $id, 'option', 100);
        if ($optionId === '' || $optionId === 'none') {
            return null;
        }
        if (!isset($group['options'][$optionId])) {
            throw new Exception('SYS_FIELD_INVALID_INPUT', array(htmlspecialchars((string) $group['title'], ENT_QUOTES, 'UTF-8')));
        }
        $option = $group['options'][$optionId];
        $choice = array(
            'title' => (string) $group['title'],
            'option' => $optionId,
            'name' => (string) $option['name'],
            'price' => (string) ($option['price'] ?? ''),
            'related' => !empty($option['related'])
        );
        // Angaben zu einer weiteren Person nur speichern, wenn die Option sie vorsieht
        foreach (self::RELATED as $key => $length) {
            $choice[$key] = self::canHaveRelated($option) ? self::text($values, $id, $key, $length) : '';
        }

        return $choice;
    }

    /**
     * @param array<string,mixed> $values gesendete Werte
     * @param string $id ID der Gruppe
     * @param string $key Name der Angabe
     * @param int $length größte Länge
     * @return string Text ohne HTML
     */
    private static function text(array $values, string $id, string $key, int $length): string
    {
        $value = $values[self::fieldName($id, $key)] ?? '';

        return is_scalar($value) ? mb_substr(trim(StringUtils::strStripTags((string) $value)), 0, $length) : '';
    }
}
