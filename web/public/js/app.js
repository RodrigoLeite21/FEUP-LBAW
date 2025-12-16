/**
 * Attach all event listeners to existing DOM elements.
 * Called once when the page loads.
 */
function addEventListeners() {
    const profileDropdownButton = document.getElementById(
        "profileDropdownButton"
    );
    const profileDropdownMenu = document.getElementById("profileDropdownMenu");
    const notificationDropdown = document.getElementById("notificationDropdown");

    if (profileDropdownButton && profileDropdownMenu) {
        profileDropdownButton.addEventListener("click", (e) => {
            e.stopPropagation();
            
            if (notificationDropdown && notificationDropdown.style.display !== 'none') {
                notificationDropdown.style.display = 'none';
            }
            
            profileDropdownMenu.classList.toggle("hidden");
        });

        document.addEventListener("click", (e) => {
            if (!profileDropdownMenu.classList.contains("hidden")) {
                profileDropdownMenu.classList.add("hidden");
            }
        });
    }

    const searchCampaignInput = document.getElementById("search");
    const originalSearchCampaignInputValue = searchCampaignInput.value;
    const searchCampaignInputEnterButton =
        document.getElementById("searchSubmitButton");

    if (searchCampaignInput && searchCampaignInputEnterButton) {
        searchCampaignInput.addEventListener("input", () => {
            searchCampaignInputEnterButtonToggle(
                searchCampaignInput,
                searchCampaignInputEnterButton,
                originalSearchCampaignInputValue ?? ""
            );
        });
        searchCampaignInputEnterButtonToggle(
            searchCampaignInput,
            searchCampaignInputEnterButton,
            originalSearchCampaignInputValue ?? ""
        );
    }

    const passwordVisibilityToggles = document.querySelectorAll(
        '[data-toggle="password"]'
    );

    passwordVisibilityToggles.forEach((btn) => {
        btn.addEventListener("click", () => togglePasswordVisibility(btn));
    });
}

/**
 * Encode a data object into URL-encoded form data.
 * Example: {a: 1, b: 2} → "a=1&b=2"
 */
function encodeForAjax(data) {
    return data ? new URLSearchParams(data).toString() : null;
}

/**
 * Send an AJAX request using the Fetch API.
 * Handles CSRF tokens and common headers.
 */
async function sendAjaxRequest(method, url, data, handler) {
    try {
        const response = await fetch(url, {
            method,
            headers: {
                "X-CSRF-TOKEN": document.querySelector(
                    'meta[name="csrf-token"]'
                ).content,
                "Content-Type": "application/x-www-form-urlencoded",
                "Accept": "application/json",
            },
            body: data ? encodeForAjax(data) : null,
        });

        if (!response.ok) {
            const errorData = await response.json().catch(() => ({ message: 'Request failed' }));
            handler({ success: false, message: errorData.message || 'Request failed' });
            return;
        }

        const json = await response.json();
        handler(json);
    } catch (err) {
        console.error("Request failed:", err);
        handler({ success: false, message: 'Network error. Please try again.' });
    }
}

/**
 * Show a return button on search-campaign inputs when the input changes.
 */
function searchCampaignInputEnterButtonToggle(
    searchCampaignInput,
    searchCampaignInputEnterButton,
    originalSearchCampaignInputValue
) {
    if (searchCampaignInput.value.trim() !== originalSearchCampaignInputValue) {
        searchCampaignInputEnterButton.classList.remove("hidden");
        searchCampaignInputEnterButton.classList.add("flex");
    } else {
        searchCampaignInputEnterButton.classList.add("hidden");
        searchCampaignInputEnterButton.classList.remove("flex");
    }
}

/**
 * Normalize checkboxes to their default state after page load
 * (fixes back/forward navigation restoring wrong state).
 */
function normalizeCheckboxesToServer() {
    document
        .querySelectorAll("li.item input[type=checkbox]")
        .forEach((cb) => (cb.checked = cb.defaultChecked));
}

function togglePasswordVisibility(btn) {
    const parent = btn.closest("div");
    if (!parent) return;

    const input = parent.querySelector("input");
    if (!input) return;

    const isPassword = input.type === "password";
    input.type = isPassword ? "text" : "password";

    const showIcon = btn.querySelector('[data-icon="show"]');
    const hideIcon = btn.querySelector('[data-icon="hide"]');

    if (showIcon && hideIcon) {
        if (isPassword) {
            showIcon.style.display = "none";
            hideIcon.style.display = "inline";
        } else {
            showIcon.style.display = "inline";
            hideIcon.style.display = "none";
        }
    }
}

document.addEventListener("DOMContentLoaded", () => {
    normalizeCheckboxesToServer();
    addEventListeners();
});

window.addEventListener("pageshow", normalizeCheckboxesToServer);
