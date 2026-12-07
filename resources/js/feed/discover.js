/**
 * resources/js/feed/discover.js
 * 
 * Alpine.js component for discover section navigation
 * @returns {Object} Alpine component data and methods
 */
export default function discover() {
    return {
        activeTab: 'explore',
        tabs: [
            { id: 'explore', label: 'Explore', icon: 'explore' },
            { id: 'popular', label: 'Popular', icon: 'trending_up' },
            { id: 'recent', label: 'Recent', icon: 'history' }
        ],
        
        /**
         * Set active tab
         * @param {String} tabId - Tab ID to activate
         */
        setActiveTab(tabId) {
            this.activeTab = tabId;
            // Emit event for parent component to handle filtering
            this.$dispatch('discover-tab-changed', { tab: tabId });
        }
    };
}
