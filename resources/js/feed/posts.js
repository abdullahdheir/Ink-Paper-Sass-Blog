/**
 * resources/js/feed/posts.js
 *
 * Alpine.js component for posts with load more pagination
 * @param {Array} initialPosts - Initial posts to display
 * @param {Object} pagination - Initial pagination metadata
 * @returns {Object} Alpine component data and methods
 */
export default function posts(initialPosts = [], pagination = {}) {
    return {
        posts: initialPosts,
        currentPage: pagination.current_page || 1,
        lastPage: pagination.last_page || 1,
        loading: false,
        hasMore: pagination.current_page < pagination.last_page,

        /**
         * Load more posts
         */
        async loadMore() {
            if (this.loading || !this.hasMore) return;

            this.loading = true;
            try {
                const nextPage = this.currentPage + 1;
                const response = await window.axios.get(
                    `/feed/posts?page=${nextPage}`,
                );

                this.posts = [...this.posts, ...response.data.data];
                this.currentPage = response.data.current_page;
                this.lastPage = response.data.last_page;
                this.hasMore = this.currentPage < this.lastPage;
            } catch (error) {
                console.error("Error loading posts:", error);
            } finally {
                this.loading = false;
            }
        },

        /**
         * Filter posts by discover tab
         * @param {String} tab - Tab filter (explore, popular, recent)
         */
        async filterByTab(tab) {
            this.loading = true;
            try {
                const response = await window.axios.get(
                    `/feed/posts?filter=${tab}`,
                );
                this.posts = response.data.data;
                this.currentPage = response.data.current_page;
                this.lastPage = response.data.last_page;
                this.hasMore = this.currentPage < this.lastPage;
            } catch (error) {
                console.error("Error filtering posts:", error);
            } finally {
                this.loading = false;
            }
        },
    };
}
