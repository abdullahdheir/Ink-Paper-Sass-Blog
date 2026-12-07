/**
 * resources/js/feed/tags.js
 *
 * Alpine.js component for tags section with dynamic loading
 * @param {Array} initialTags - Initial tags to display
 * @returns {Object} Alpine component data and methods
 */
export default function tags(initialTags = []) {
    return {
        tags: initialTags,
        loading: false,

        /**
         * Load more tags
         * @param {Number} page - Page number to load
         */
        async loadMore(page = 1) {
            if (this.loading) return;

            this.loading = true;
            try {
                const response = await window.axios.get(
                    "/feed/tags?page=" + page,
                );
                this.tags = [...this.tags, ...response.data.data];
            } catch (error) {
                console.error("Error loading tags:", error);
            } finally {
                this.loading = false;
            }
        },
    };
}
