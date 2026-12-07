/**
 * resources/js/feed/authors.js
 *
 * Alpine.js component for recommended authors section
 * @param {Array} initialAuthors - Initial authors to display
 * @returns {Object} Alpine component data and methods
 */
export default function authors(initialAuthors = []) {
    return {
        authors: initialAuthors,
        loading: false,

        /**
         * Toggle follow status for an author
         * @param {Number} authorId - Author ID
         * @param {Boolean} isFollowing - Current follow status
         */
        async toggleFollow(authorId, isFollowing) {
            try {
                if (isFollowing) {
                    await window.axios.delete(`/authors/${authorId}/follow`);
                } else {
                    await window.axios.post(`/authors/${authorId}/follow`);
                }

                // Update local state
                const author = this.authors.find((a) => a.id === authorId);
                if (author) {
                    author.is_following = !isFollowing;
                }
            } catch (error) {
                console.error("Error toggling follow:", error);
            }
        },

        /**
         * Load more recommended authors
         * @param {Number} page - Page number to load
         */
        async loadMore(page = 1) {
            if (this.loading) return;

            this.loading = true;
            try {
                const response = await window.axios.get(
                    "/feed/authors/recommended?page=" + page,
                );

                this.authors = [...this.authors, ...response.data.data];
            } catch (error) {
                console.error("Error loading authors:", error);
            } finally {
                this.loading = false;
            }
        },
    };
}
