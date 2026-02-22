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

    /**
     * Carousel component
     * Supports auto-play, prev/next navigation, dot indicators,
     * pause on hover, and keyboard navigation (arrow keys).
     *
     * Configuration is read from data-* attributes on the root element:
     *   data-autoplay="1|0"  - Whether to auto-advance slides
     *   data-interval="5000" - Auto-play interval in milliseconds
     *   data-total="3"       - Total number of slides
     */
    Alpine.data('ewsCarousel', function () {
        return {
            /** @type {number} Index of the currently active slide */
            active: 0,

            /** @type {boolean} Whether auto-play is enabled */
            autoplay: false,

            /** @type {number} Auto-play interval in ms */
            interval: 5000,

            /** @type {number} Total number of slides */
            total: 0,

            /** @type {number|null} Reference to the auto-play timer */
            timer: null,

            /** @type {boolean} Whether auto-play is paused (e.g. on hover) */
            paused: false,

            /**
             * Initialise the component - read config from data attributes
             * and start auto-play if configured.
             */
            init: function () {
                var el = this.$el;
                this.autoplay = el.getAttribute('data-autoplay') === '1';
                this.interval = parseInt(el.getAttribute('data-interval'), 10) || 5000;
                this.total = parseInt(el.getAttribute('data-total'), 10) || 0;

                if (this.autoplay && this.total > 1) {
                    this.startTimer();
                }
            },

            /**
             * Navigate to the next slide.
             */
            next: function () {
                this.active = (this.active + 1) % this.total;
                this.restartTimer();
            },

            /**
             * Navigate to the previous slide.
             */
            prev: function () {
                this.active = (this.active - 1 + this.total) % this.total;
                this.restartTimer();
            },

            /**
             * Navigate to a specific slide.
             * @param {number} index
             */
            goTo: function (index) {
                this.active = index;
                this.restartTimer();
            },

            /**
             * Pause auto-play (e.g. on mouse enter).
             */
            pause: function () {
                this.paused = true;
                this.clearTimer();
            },

            /**
             * Resume auto-play (e.g. on mouse leave).
             */
            resume: function () {
                this.paused = false;
                if (this.autoplay && this.total > 1) {
                    this.startTimer();
                }
            },

            /**
             * Start the auto-play timer.
             */
            startTimer: function () {
                var self = this;
                this.clearTimer();
                this.timer = setInterval(function () {
                    if (!self.paused) {
                        self.active = (self.active + 1) % self.total;
                    }
                }, this.interval);
            },

            /**
             * Clear the auto-play timer.
             */
            clearTimer: function () {
                if (this.timer) {
                    clearInterval(this.timer);
                    this.timer = null;
                }
            },

            /**
             * Restart the timer after manual navigation.
             */
            restartTimer: function () {
                if (this.autoplay && this.total > 1 && !this.paused) {
                    this.startTimer();
                }
            },

            /**
             * Clean up when the component is destroyed.
             */
            destroy: function () {
                this.clearTimer();
            }
        };
    });

});
