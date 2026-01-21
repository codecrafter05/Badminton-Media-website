// Analytics Tracking Script
(function() {
    'use strict';
    
    // Get visitor ID from cookie
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
        return null;
    }
    
    // Get current page path (normalize to match backend)
    function getPagePath() {
        const path = window.location.pathname || '/';
        // Ensure it starts with / and handle root path
        return path === '/' ? '/' : path;
    }
    
    // Track page visit duration
    let startTime = Date.now();
    let durationInterval;
    let isPageVisible = true;
    
    // Track when user leaves the page
    function trackDuration() {
        const duration = Math.floor((Date.now() - startTime) / 1000); // in seconds
        
        fetch('/api/analytics/update-duration', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            credentials: 'include',
            body: JSON.stringify({
                page_path: getPagePath(),
                duration: duration,
            }),
        }).catch(err => console.error('Analytics error:', err));
    }
    
    // Update duration every 10 seconds
    durationInterval = setInterval(trackDuration, 10000);
    
    // Track duration when page is hidden (user switches tab or closes)
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            trackDuration();
            clearInterval(durationInterval);
        } else {
            startTime = Date.now();
            durationInterval = setInterval(trackDuration, 10000);
        }
    });
    
    // Track duration before page unload
    window.addEventListener('beforeunload', function() {
        trackDuration();
        // Send with navigator.sendBeacon for reliability
        const duration = Math.floor((Date.now() - startTime) / 1000);
        const data = JSON.stringify({
            page_path: getPagePath(),
            duration: duration,
        });
        
        navigator.sendBeacon('/api/analytics/update-duration', new Blob([data], {
            type: 'application/json'
        }));
    });
    
    // Track button clicks
    function trackButtonClick(button, buttonType, relatedId = null, relatedName = null) {
        const url = button.href || button.getAttribute('data-url') || null;
        
        fetch('/api/analytics/track-click', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
            },
            credentials: 'include',
            body: JSON.stringify({
                button_type: buttonType,
                button_text: button.textContent?.trim() || button.innerText?.trim() || '',
                page_path: getPagePath(),
                url: url,
                related_id: relatedId,
                related_name: relatedName,
            }),
        }).catch(err => console.error('Analytics click error:', err));
    }
    
    // Track Google Map button clicks
    document.addEventListener('DOMContentLoaded', function() {
        // Track all "View on Map" buttons
        const mapButtons = document.querySelectorAll('.place-map-link, a[href*="maps.google"], a[href*="google.com/maps"]');
        mapButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                const placeCard = button.closest('.place-card');
                const placeName = placeCard?.querySelector('.place-name')?.textContent?.trim() || null;
                const placeId = placeCard?.getAttribute('data-place-id') || null;
                
                trackButtonClick(button, 'google_map', placeId, placeName);
            });
        });
        
        // Track download buttons
        const downloadButtons = document.querySelectorAll('.media-download-btn, a[download]');
        downloadButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                trackButtonClick(button, 'download');
            });
        });
        
        // Track zoom buttons
        const zoomButtons = document.querySelectorAll('.media-zoom-btn, .zoom-btn');
        zoomButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                trackButtonClick(button, 'zoom');
            });
        });
    });
    
})();
