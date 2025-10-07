document.addEventListener("DOMContentLoaded", function () {
    const container = document.getElementById("other-news-container");

    function loadOtherNews() {
        fetch("fetch_other_news.php")
            .then(response => response.text())
            .then(data => {
                container.innerHTML = data;
            })
            .catch(error => console.error("Error loading news:", error));
    }

    // First load
    loadOtherNews();

    // Refresh every 10 seconds
    setInterval(loadOtherNews, 10000);
});
