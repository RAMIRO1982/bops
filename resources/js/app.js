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
    paintStar(e.target, '#38BDF8');
}

window.restoreStars = function (e) {
    restoreStar(e.target);
}

function paintStar(element, color) {
    if (element === null || element.getAttribute('active') === 'no') {
        return;
    }
    element.setAttribute('fill', color);
    if(element.getElementsByTagName('path')[0] !== undefined) {
        element.getElementsByTagName('path')[0].setAttribute('stroke', '#1095ce');
    }

    paintStar(element.previousElementSibling, color);
}

function restoreStar(element) {
    if (element === null || element.getAttribute('active') === 'no') {
        return;
    }

    if (element.getAttribute('checked') === 'true') {
        let starColor = (element.getAttribute('user-rating') === '1') ? '#38BDF8' : '#f7da47';
        element.setAttribute('fill', starColor);
        let borderColor = (element.getAttribute('user-rating') === '1') ? '#1095ce' : '#938d13';
        if(element.getElementsByTagName('path')[0] !== undefined) {
            element.getElementsByTagName('path')[0].setAttribute('stroke', borderColor);
        }
    } else {
        element.setAttribute('fill', 'none');
        if(element.getElementsByTagName('path')[0] !== undefined) {
            element.getElementsByTagName('path')[0].setAttribute('stroke', '#938d13');
        }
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
    // Magic: $tooltip
    Alpine.magic('tooltip', el => message => {
        let instance = tippy(el, {
            content: message,
            trigger: 'manual'
        })

        instance.show()

        setTimeout(() => {
            instance.hide()

            setTimeout(() => instance.destroy(), 150)
        }, 2000)
    })

    // Directive: x-tooltip
    Alpine.directive('tooltip', (el, {expression}) => {
        tippy(el, {
            content: expression,
            onShow(instance) {
                if (document.activeElement === el) {
                    return el.matches(':hover');
                }
                return true;
            }
        })
    })
})

