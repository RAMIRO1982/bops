import './bootstrap';

import { Select, initTE } from "tw-elements";
initTE({ Select });

window.Select = Select;

if(document.getElementById('selectedServices') !== null) {
    const selectedServices = new Select(document.getElementById('selectedServices'));

    window.clearServices = function () {
        selectedServices.setValue('');
    };
}
if(document.getElementById('selectedSegments') !== null) {
    const selectedSegments = new Select(document.getElementById('selectedSegments'));

    window.clearSegments = function () {
        selectedSegments.setValue('');
    };
}
if(document.getElementById('selectedLocations') !== null) {
    const selectedLocations = new Select(document.getElementById('selectedLocations'));

    window.clearLocations = function () {
        selectedLocations.setValue('');
    };
}
if(document.getElementById('selectedCoverages') !== null) {
    const selectedCoverages = new Select(document.getElementById('selectedCoverages'));

    window.clearCoverages = function () {
        selectedCoverages.setValue('');
    };
}
if(document.getElementById('selectedExperiences') !== null) {
    const selectedExperiences = new Select(document.getElementById('selectedExperiences'));

    window.clearExperiences = function () {
        selectedExperiences.setValue('');
    };
}

if(document.getElementById('selectedCompanyTypes') !== null) {
    const selectedCompanyTypes = new Select(document.getElementById('selectedCompanyTypes'));

    window.clearCompanyTypes = function () {
        selectedCompanyTypes.setValue('');
    };
}

if(document.getElementById('selectedMultinationals') !== null) {
    const selectedMultinationals = new Select(document.getElementById('selectedMultinationals'));

    window.clearMultinationals = function () {
        selectedMultinationals.setValue('');
    };
}

if(document.getElementById('selectedEmployees') !== null) {
    const selectedEmployees = new Select(document.getElementById('selectedEmployees'));

    window.clearEmployees = function () {
        selectedEmployees.setValue('');
    };
}

if(document.getElementById('selectedSales') !== null) {
    const selectedSales = new Select(document.getElementById('selectedSales'));

    window.clearSales = function () {
        selectedSales.setValue('');
    };
}

if(document.getElementById('selectedCertifications') !== null) {
    const selectedCertifications = new Select(document.getElementById('selectedCertifications'));

    window.clearCertifications = function () {
        selectedCertifications.setValue('');
    };
}

if(document.getElementById('selectedPayments') !== null) {
    const selectedPayments = new Select(document.getElementById('selectedPayments'));

    window.clearPayments = function () {
        selectedPayments.setValue('');
    };
}


