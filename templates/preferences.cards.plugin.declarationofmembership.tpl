{* Bereich unter Einstellungen → Erweiterungen und Seite modules/preferences.php: Karten nach Zweck gebündelt,
   eine Karte je Formular. Gruppen mit mehreren Karten erhalten eine Überschrift. *}
<div class="pdm-preferences" data-required-fields-url="{$pdmRequiredFieldsUrl}" data-procedure-enabled="{if $pdmProcedureEnabled}1{else}0{/if}">
    <div class="alert alert-info d-flex align-items-start" role="note">
        <i class="bi bi-building me-2 mt-1" aria-hidden="true"></i><div>{$pdmOrgNote}</div>
    </div>
    {foreach $pdmGroups as $group}
        <section class="pdm-preferences-group mb-4{if $group.procedureOnly} pdm-procedure-on{/if}" id="{$group.id}"{if $group.showHeading} aria-labelledby="{$group.id}_heading"{/if}>
            {if $group.showHeading}
                <h2 class="h5 mb-3 pb-2 border-bottom" id="{$group.id}_heading"><i class="bi {$group.icon} me-2" aria-hidden="true"></i>{$group.title}</h2>
            {/if}
            {foreach $group.cards as $card}
                <div class="card admidio-tabbed-field-group" id="pdm_card_{$card.id}">
                    <div class="card-header"><i class="bi {$card.icon} me-1" aria-hidden="true"></i>{$card.title}</div>
                    <div class="card-body">
                        {if $card.desc neq ''}
                            <p class="text-body-secondary small">{$card.desc}</p>
                        {/if}
                        <div class="pdm-card-content">{$card.html}</div>
                    </div>
                </div>
            {/foreach}
        </section>
    {/foreach}
</div>
{literal}
<script>
    // Schalter „Eigenes Antragsverfahren verwenden“: .pdm-procedure-on nur eingeschaltet zeigen,
    // .pdm-procedure-off nur ausgeschaltet. Ohne JavaScript bleibt alles sichtbar.
    function pdmSyncProcedure(animate) {
        $(".pdm-preferences").each(function () {
            var root = $(this);
            var toggle = root.find("#application_active");
            if (toggle.length === 0) {
                return;
            }
            var enabled = toggle.prop("checked");
            var ids = [];
            root.find(".pdm-procedure-on, .pdm-procedure-off").each(function () {
                var visible = $(this).hasClass("pdm-procedure-on") === enabled;
                if ($(this).hasClass("pdm-procedure-on")) {
                    ids.push(this.id);
                }
                // gesperrte Felder prüft der Browser nicht und sendet sie nicht; die gespeicherten Werte bleiben
                $(this).children("fieldset").prop("disabled", !visible);
                if (visible) {
                    // Select2 misst in verborgenen Bereichen eine falsche Breite
                    $(this).find(".select2-container").css("width", "100%");
                }
                if (animate && window.bootstrap && bootstrap.Collapse) {
                    bootstrap.Collapse.getOrCreateInstance(this, {toggle: false})[visible ? "show" : "hide"]();
                } else if (!$(this).hasClass("collapsing")) {
                    $(this).addClass("collapse").toggleClass("show", visible);
                }
            });
            // Die Ereignisse dürfen nicht nach oben gelangen: Auf kleinen Bildschirmen liegt der Bereich in einem
            // Accordion von Admidio, das ihn sonst neu lädt und die Eingaben verwirft. Während einer Animation nimmt
            // Bootstrap keine Änderung an, deshalb danach noch einmal abgleichen.
            root.find(".pdm-procedure-on, .pdm-procedure-off").off(".pdmProcedure")
                .on("show.bs.collapse.pdmProcedure hide.bs.collapse.pdmProcedure", function (event) {
                    event.stopPropagation();
                })
                .on("shown.bs.collapse.pdmProcedure hidden.bs.collapse.pdmProcedure", function (event) {
                    event.stopPropagation();
                    pdmSyncProcedure(true);
                });
            toggle.attr({"aria-controls": ids.join(" "), "aria-expanded": enabled ? "true" : "false"});
            root.find("#pdm_procedure_unsaved").toggleClass("d-none", enabled === (String(root.data("procedure-enabled")) === "1"));
        });
    }
    pdmSyncProcedure(false);
    $(document).off(".pdmProcedure")
        .on("change.pdmProcedure", "#application_active", function () { pdmSyncProcedure(true); })
        .on("ajaxSuccess.pdmProcedure", function (event, xhr, settings, data) {
            if (!settings.url || settings.url.indexOf("panel=") === -1) {
                return;
            }
            var result = data;
            if (typeof result === "string") {
                try { result = JSON.parse(result); } catch (e) { return; }
            }
            if (!result) {
                return;
            }
            if (result.status === "success" && settings.url.indexOf("panel=Application") !== -1) {
                // der gesendete Stand ist gespeichert; Fehler der Einrichtung hat der Server dabei geprüft
                var enabled = settings.data instanceof FormData && settings.data.get("application_active") === "1";
                $(".pdm-preferences").data("procedure-enabled", enabled ? "1" : "0");
                $(".pdm-config-errors").remove();
                pdmSyncProcedure(true);
            }
            if (result.status === "error" && Array.isArray(result.cards) && result.cards.length > 0) {
                // Links zu den Karten, in denen sich der Fehler beheben lässt
                var links = $("<div>", {"class": "d-flex flex-wrap column-gap-4"});
                result.cards.forEach(function (card) {
                    links.append($("<a>", {"class": "alert-link d-inline-flex align-items-center py-2", href: "#" + card.id, text: card.title}));
                });
                $(".pdm-preferences form").filter(function () {
                    return $(this).attr("action") === settings.url;
                }).find(".form-alert").append(links);
            }
        });
    $(window).off("pageshow.pdmProcedure").on("pageshow.pdmProcedure", function () { pdmSyncProcedure(false); });

    // Nach dem Speichern der Anzeigefelder die Karte „Pflichtfelder und Infotexte“ neu laden,
    // damit dort sofort die gewählten Felder erscheinen (ohne die Seite neu zu laden)
    $(document).off("ajaxSuccess.pdm").on("ajaxSuccess.pdm", function (event, xhr, settings, data) {
        if (!settings.url || settings.url.indexOf("panel=DisplayedFields") === -1) {
            return;
        }
        var result = data;
        if (typeof result === "string") {
            try { result = JSON.parse(result); } catch (e) { return; }
        }
        var url = $(".pdm-preferences").data("required-fields-url");
        if (!result || result.status !== "success" || !url) {
            return;
        }
        $.get(url, function (html) {
            $("#pdm_card_required_fields .pdm-card-content").html(html);
            pdmSyncProcedure(false);
        });
    });
</script>
{/literal}
