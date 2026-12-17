document.addEventListener('DOMContentLoaded', function() {
    fetch('backend.php')
        .then(response => response.json())
        .then(data => {
            const dataContainer = document.getElementById('data-container');
            if (data.length > 0) {
                let html = ''; // Initialize an empty string for HTML
                data.forEach(announcement => {
                    html += `<div style="margin-bottom: 20px; border-bottom: 1px solid #ccc; padding-bottom: 10px;">`;
                    html += `<p><strong>Announcement:</strong> ${announcement.Announcement}</p>`;
                    html += `<p><strong>Start Date:</strong> ${announcement.StartDate}</p>`;
                    html += `<p><strong>End Date:</strong> ${announcement.EndDate}</p>`;
                    html += `</div>`;
                });
                dataContainer.innerHTML = html; // Set the innerHTML after the loop
            } else {
                dataContainer.innerHTML = "<p>No data to display.</p>";
            }
        })
        .catch(error => console.error('Error:', error));
});