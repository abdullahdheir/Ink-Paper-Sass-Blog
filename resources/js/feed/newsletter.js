/**
 * resources/js/feed/newsletter.js
 *
 * Alpine.js component for Sunday Edition newsletter signup
 * @returns {Object} Alpine component data and methods
 */
export default function newsletter() {
    return {
        email: "",
        loading: false,
        success: false,
        error: "",

        /**
         * Subscribe to newsletter
         */
        async subscribe() {
            if (!this.email || !this.isValidEmail(this.email)) {
                this.error = "Please enter a valid email address";
                return;
            }

            this.loading = true;
            this.error = "";

            try {
                await window.axios.post("/newsletter/subscribe", {
                    email: this.email,
                });

                this.success = true;
                this.email = "";
            } catch (error) {
                this.error =
                    error.response?.data?.message ||
                    "Subscription failed. Please try again.";
            } finally {
                this.loading = false;
            }
        },

        /**
         * Validate email format
         * @param {String} email - Email to validate
         * @returns {Boolean} Valid email or not
         */
        isValidEmail(email) {
            const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return re.test(email);
        },
    };
}
