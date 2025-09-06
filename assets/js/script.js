// FastAstro Chat - Minimal JavaScript
document.addEventListener('DOMContentLoaded', function() {
    console.log('FastAstro Chat - Loaded');
});

// Hide loading overlay when iframe loads
function hideLoading() {
    const loadingOverlay = document.getElementById('loading-overlay');
    if (loadingOverlay) {
        loadingOverlay.style.opacity = '0';
        setTimeout(() => {
            loadingOverlay.style.display = 'none';
        }, 300);
    }
}