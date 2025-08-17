// General scripts for the SocialNet project

// Show alerts with a delay
function showAlert(message, type = "info", delay = 3000) {
  const alertDiv = document.createElement("div");
  alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
  alertDiv.role = "alert";
  alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;

  document.body.appendChild(alertDiv);

  // Automatically remove the alert after the specified delay
  setTimeout(() => {
    alertDiv.classList.remove("show");
    alertDiv.addEventListener("transitionend", () => alertDiv.remove());
  }, delay);
}

// Utility function to handle AJAX errors
function handleAjaxError(xhr, status, error) {
  console.error(`AJAX Error: ${status} - ${error}`);
  showAlert("An unexpected error occurred. Please try again later.", "danger");
}

// Common setup for AJAX requests
$(document).ajaxError(function (event, jqxhr, settings, thrownError) {
  handleAjaxError(jqxhr, settings.type, thrownError);
});
