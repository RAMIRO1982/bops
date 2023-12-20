import './bootstrap';

import {
    Select,
    Modal,
    Ripple,
    initTE
} from "tw-elements";

initTE({Select, Modal, Ripple});

window.Select = Select;

if (document.getElementById('selectedServices') !== null) {
    const selectedServices = new Select(document.getElementById('selectedServices'));

    window.clearServices = function () {
        selectedServices.setValue('');
    };
}
if (document.getElementById('selectedSegments') !== null) {
    const selectedSegments = new Select(document.getElementById('selectedSegments'));

    window.clearSegments = function () {
        selectedSegments.setValue('');
    };

    document.addEventListener('segment-selected', (e) => {
        let values = selectedSegments.value;
        values.push(e.detail[0].toString());
        selectedSegments.setValue(values);
    });
}
if (document.getElementById('selectedLocations') !== null) {
    const selectedLocations = new Select(document.getElementById('selectedLocations'));

    window.clearLocations = function () {
        selectedLocations.setValue('');
    };
}
if (document.getElementById('selectedCoverages') !== null) {
    const selectedCoverages = new Select(document.getElementById('selectedCoverages'));

    window.clearCoverages = function () {
        selectedCoverages.setValue('');
    };
}
if (document.getElementById('selectedExperiences') !== null) {
    const selectedExperiences = new Select(document.getElementById('selectedExperiences'));

    window.clearExperiences = function () {
        selectedExperiences.setValue('');
    };
}

if (document.getElementById('selectedCompanyTypes') !== null) {
    const selectedCompanyTypes = new Select(document.getElementById('selectedCompanyTypes'));

    window.clearCompanyTypes = function () {
        selectedCompanyTypes.setValue('');
    };
}

if (document.getElementById('selectedMultinationals') !== null) {
    const selectedMultinationals = new Select(document.getElementById('selectedMultinationals'));

    window.clearMultinationals = function () {
        selectedMultinationals.setValue('');
    };
}

if (document.getElementById('selectedEmployees') !== null) {
    const selectedEmployees = new Select(document.getElementById('selectedEmployees'));

    window.clearEmployees = function () {
        selectedEmployees.setValue('');
    };
}

if (document.getElementById('selectedSales') !== null) {
    const selectedSales = new Select(document.getElementById('selectedSales'));

    window.clearSales = function () {
        selectedSales.setValue('');
    };
}

if (document.getElementById('selectedCertifications') !== null) {
    const selectedCertifications = new Select(document.getElementById('selectedCertifications'));

    window.clearCertifications = function () {
        selectedCertifications.setValue('');
    };
}

if (document.getElementById('selectedPayments') !== null) {
    const selectedPayments = new Select(document.getElementById('selectedPayments'));

    window.clearPayments = function () {
        selectedPayments.setValue('');
    };
}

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
