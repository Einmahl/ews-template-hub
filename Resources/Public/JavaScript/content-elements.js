/**
 * EWS Template Hub - Content Element Alpine.js Components
 *
 * Requires Alpine.js to be loaded before this script.
 * These components provide interactivity for Accordion and Tabs content elements.
 */
document.addEventListener('alpine:init', function () {

    /**
     * Accordion component
     * Supports single-panel open behaviour (toggling).
     */
    Alpine.data('ewsAccordion', function () {
        return {
            /** @type {number|null} Index of the currently open panel, or null if all closed */
            open: null,

            /**
             * Toggle a panel open/closed
             * @param {number} index
             */
            toggle: function (index) {
                this.open = this.open === index ? null : index;
            }
        };
    });

    /**
     * Tabs component
     * First tab is active by default.
     */
    Alpine.data('ewsTabs', function () {
        return {
            /** @type {number} Index of the currently active tab */
            activeTab: 0
        };
    });

});
