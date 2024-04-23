import './bootstrap';

import {
    Select,
    Modal,
    Ripple,
    initTE
} from "tw-elements";

initTE({Select, Modal, Ripple});

window.Select = Select;

window.hoverStars = function (e) {
    paintStar(e.target, '#2684FC');
}

window.restoreStars = function (e) {
    restoreStar(e.target);
}

function paintStar(element, color) {
    if (element === null) {
        return;
    }
    element.setAttribute('fill', color);
    element.getElementsByTagName('path')[0].setAttribute('stroke', 'blue');

    paintStar(element.previousElementSibling, color);
}

function restoreStar(element) {
    if (element === null) {
        return;
    }

    if (element.getAttribute('checked') === '1') {
        let starColor = (element.getAttribute('user-rating') === '1') ? '#2684FC' : '#FFA41C';
        element.setAttribute('fill', starColor);
        let borderColor = (element.getAttribute('user-rating') === '1') ? 'blue' : '#E5944D';
        element.getElementsByTagName('path')[0].setAttribute('stroke', borderColor);
    } else {
        element.setAttribute('fill', 'none');
        element.getElementsByTagName('path')[0].setAttribute('stroke', '#E5944D');
    }

    restoreStar(element.previousElementSibling);
}

window.toKebabCase = function (str) {
    return str.replace(/([a-z])([A-Z])/g, '$1-$2').toLowerCase();
};

// Tippy
import tippy from "tippy.js";
import 'tippy.js/dist/tippy.css';
window.tippy = tippy;

// Datepicker
import datepicker from 'daterangepicker';
window.datepicker = datepicker;

document.addEventListener('alpine:init', () => {
    window.currentDate = moment();

    // Magic: $tooltip
    Alpine.magic('tooltip', el => message => {
        let instance = tippy(el, {content: message, trigger: 'manual'})

        instance.show()

        setTimeout(() => {
            instance.hide()

            setTimeout(() => instance.destroy(), 150)
        }, 2000)
    })

    // Directive: x-tooltip
    Alpine.directive('tooltip', (el, {expression}) => {
        tippy(el, {content: expression})
    })
})

