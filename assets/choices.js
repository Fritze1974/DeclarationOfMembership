/* Auswahl der Mitgliedschaft: zeigt nur, was zur gewählten Option gehört. Geprüft wird immer auf dem Server. */
(function () {
    "use strict";

    // Alter am Stichtag der Option, ohne Stichtag heute
    function ageAt(value, date) {
        var birthday = new Date(value + "T00:00:00");
        if (!value || isNaN(birthday)) { return null; }
        var today = date ? new Date(date + "T00:00:00") : new Date();
        var age = today.getFullYear() - birthday.getFullYear();
        if (today.getMonth() < birthday.getMonth() || (today.getMonth() === birthday.getMonth() && today.getDate() < birthday.getDate())) { age--; }
        return Math.max(age, 0);
    }

    function fits(radio, birthday) {
        var age = birthday ? ageAt(birthday.value, radio.dataset.ageDate) : null;
        var from = radio.dataset.ageFrom, to = radio.dataset.ageTo;
        return age === null || ((from === "" || age >= Number(from)) && (to === "" || age <= Number(to)));
    }

    // Formular des Antragstellers
    function initChoice(group) {
        var toggle = group.querySelector(".pdm-choice-switch");
        var options = group.querySelector(".pdm-choice-options");
        var related = group.querySelector(".pdm-choice-related");
        var optional = group.querySelector(".pdm-choice-optional");
        var inputs = Array.from(related.querySelectorAll("input"));
        var radios = Array.from(options.querySelectorAll("input[type=radio]"));
        var birthday = document.getElementById(group.dataset.birthday);
        var hint = group.querySelector(".pdm-choice-age");
        var hintText = hint.textContent;
        // eine eigene Wahl wird nie durch einen Vorschlag ersetzt
        var isChosen = radios.some(function (radio) { return radio.checked; });

        function suggest() {
            if (isChosen) { return; }
            var hasDate = !!birthday && ageAt(birthday.value) !== null;
            var candidates = radios.length === 1 ? radios : radios.filter(function (radio) {
                return hasDate && (radio.dataset.ageFrom !== "" || radio.dataset.ageTo !== "") && fits(radio, birthday);
            });
            radios.forEach(function (radio) { radio.checked = candidates.length === 1 && radio === candidates[0]; });
        }

        function update() {
            var active = !toggle || toggle.checked;
            var checked = radios.find(function (radio) { return radio.checked; });
            var kind = active && checked ? checked.dataset.related : "";
            // freiwillige Angaben sind ganz oder gar nicht auszufüllen
            var needsPerson = kind === "1" || (kind === "optional" && inputs.some(function (input) { return input.value.trim() !== ""; }));
            options.hidden = !active;
            radios.forEach(function (radio) { radio.required = active; });
            related.hidden = kind === "";
            optional.hidden = kind !== "optional";
            inputs.forEach(function (input) { input.required = needsPerson && input.dataset.required === "1"; });
            var fitting = !active || !checked || fits(checked, birthday);
            // abgelehnt wird nur, wenn es eine passende Option gibt
            var refused = !fitting && group.dataset.ageRequired === "1" && radios.some(function (radio) { return fits(radio, birthday); });
            hint.hidden = fitting;
            hint.textContent = refused ? hint.dataset.refused : hintText;
            hint.classList.toggle("text-danger", refused);
            hint.classList.toggle("text-body-secondary", !refused);
        }

        radios.forEach(function (radio) {
            radio.addEventListener("change", function () { isChosen = true; update(); });
        });
        inputs.forEach(function (input) { input.addEventListener("input", update); });
        if (toggle) { toggle.addEventListener("change", function () { suggest(); update(); }); }
        if (birthday) { birthday.addEventListener("change", function () { suggest(); update(); }); }
        suggest();
        update();
    }

    // Bestätigung durch den Verein
    function initConfirm(group) {
        var select = group.querySelector(".pdm-confirm-option select");
        var parts = { related: JSON.parse(group.dataset.related), proof: JSON.parse(group.dataset.proof) };

        function update() {
            Object.keys(parts).forEach(function (name) {
                var element = group.querySelector(".pdm-confirm-" + name);
                if (element) { element.hidden = parts[name].indexOf(select.value) < 0; }
            });
        }

        select.addEventListener("change", update);
        update();
    }

    function init() {
        document.querySelectorAll(".pdm-choice").forEach(initChoice);
        document.querySelectorAll(".pdm-confirm").forEach(initConfirm);
    }

    if (document.readyState === "loading") { document.addEventListener("DOMContentLoaded", init); } else { init(); }
})();
