/* Auswahl der Mitgliedschaft: zeigt nur, was zur gewählten Option gehört. Geprüft wird immer auf dem Server. */
(function () {
    "use strict";

    function ageAt(value) {
        var birthday = new Date(value + "T00:00:00");
        if (!value || isNaN(birthday)) { return null; }
        var today = new Date();
        var age = today.getFullYear() - birthday.getFullYear();
        if (today.getMonth() < birthday.getMonth() || (today.getMonth() === birthday.getMonth() && today.getDate() < birthday.getDate())) { age--; }
        return age;
    }

    function fits(radio, age) {
        var from = radio.dataset.ageFrom, to = radio.dataset.ageTo;
        return age === null || ((from === "" || age >= Number(from)) && (to === "" || age <= Number(to)));
    }

    // Formular des Antragstellers
    function initChoice(group) {
        var toggle = group.querySelector(".pdm-choice-switch");
        var options = group.querySelector(".pdm-choice-options");
        var related = group.querySelector(".pdm-choice-related");
        var radios = Array.from(options.querySelectorAll("input[type=radio]"));
        var birthday = document.getElementById(group.dataset.birthday);
        // eine eigene Wahl wird nie durch einen Vorschlag ersetzt
        var isChosen = radios.some(function (radio) { return radio.checked; });

        function suggest() {
            if (isChosen) { return; }
            var age = birthday ? ageAt(birthday.value) : null;
            var candidates = radios.length === 1 ? radios : radios.filter(function (radio) {
                return age !== null && (radio.dataset.ageFrom !== "" || radio.dataset.ageTo !== "") && fits(radio, age);
            });
            radios.forEach(function (radio) { radio.checked = candidates.length === 1 && radio === candidates[0]; });
        }

        function update() {
            var active = !toggle || toggle.checked;
            var checked = radios.find(function (radio) { return radio.checked; });
            var needsPerson = active && !!checked && checked.dataset.related === "1";
            options.hidden = !active;
            radios.forEach(function (radio) { radio.required = active; });
            related.hidden = !needsPerson;
            related.querySelectorAll("input").forEach(function (input) { input.required = needsPerson && input.dataset.required === "1"; });
            group.querySelector(".pdm-choice-age").hidden = !active || !checked || fits(checked, birthday ? ageAt(birthday.value) : null);
        }

        radios.forEach(function (radio) {
            radio.addEventListener("change", function () { isChosen = true; update(); });
        });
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
