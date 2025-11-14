import "./bootstrap";

document.addEventListener("DOMContentLoaded", () => {

    ////////////////////////
    ///// Search Input /////
    ////////////////////////

    const searchCampaignInput = document.getElementById("search");
    const originalSearchCampaignInputValue = searchCampaignInput.value;
    const searchCampaignInputEnterButton =
        document.getElementById("searchSubmitButton");

    function searchCampaignInputEnterButtonToggle() {
        if (
            searchCampaignInput.value.trim() !==
            originalSearchCampaignInputValue
        ) {
            searchCampaignInputEnterButton.classList.remove("hidden");
            searchCampaignInputEnterButton.classList.add("flex");
        } else {
            searchCampaignInputEnterButton.classList.add("hidden");
            searchCampaignInputEnterButton.classList.remove("flex");
        }
    }
    if (searchCampaignInput && searchCampaignInputEnterButton) {
        searchCampaignInput.addEventListener(
            "input",
            searchCampaignInputEnterButtonToggle
        );
        searchCampaignInputEnterButtonToggle();
    }

    //////////////////////////////
    ///// Profile hamburguer /////
    //////////////////////////////

    const profileDropdownButton = document.getElementById(
        "profileDropdownButton"
    );
    const profileDropdownMenu = document.getElementById("profileDropdownMenu");

    if (profileDropdownButton && profileDropdownMenu) {
        profileDropdownButton.addEventListener("click", (e) => {
            e.stopPropagation();
            profileDropdownMenu.classList.toggle("hidden");
        });

        document.addEventListener("click", (e) => {
            if (!profileDropdownMenu.classList.contains("hidden")) {
                profileDropdownMenu.classList.add("hidden");
            }
        });
    }
});
