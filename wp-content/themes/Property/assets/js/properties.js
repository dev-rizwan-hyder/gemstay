document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("propertySearchForm");
    const results = document.getElementById("propertyResults");

    form.addEventListener("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(form);
        formData.append("action", "search_properties");

        results.innerHTML = "<p class='text-center'>Searching...</p>";

        fetch(wp_vars.ajax_url, {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(html => results.innerHTML = html)
        .catch(() => results.innerHTML = "<p class='text-center text-danger'>Error loading results.</p>");
    });
});
