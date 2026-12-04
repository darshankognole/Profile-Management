
(function () {
    "use strict";

    // ======================================
    // GET ELEMENTS
    // ======================================

    const sidebar = document.getElementById("appSidebar");
    const desktopToggle = document.getElementById("sidebarToggle");
    const mobileButton = document.getElementById("mobileMenuButton");
    const mobileTopBar = document.getElementById("mobileTopBar");
    const mobileClose = document.getElementById("sidebarMobileClose");
    const overlay = document.getElementById("sidebarOverlay");
    const main = document.getElementById("pageContent");
    const sidebarTitle = document.getElementById("sidebarTitle");

    if (
        !sidebar ||
        !desktopToggle ||
        !mobileButton ||
        !mobileClose ||
        !overlay ||
        !main ||
        !sidebarTitle
    ) {
        return;
    }

    // ======================================
    // CONFIGURATION
    // ======================================

    const mobileScreen = window.matchMedia("(max-width: 600px)");

    const EXPANDED_WIDTH = 260;
    const COLLAPSED_WIDTH = 68;

    let collapsed = false;
    let mobileOpen = false;

    // ======================================
    // DESKTOP SIDEBAR
    // ======================================

function setDesktopSidebar() {
    document.body.style.removeProperty("padding-top");

    const width = collapsed
        ? COLLAPSED_WIDTH
        : EXPANDED_WIDTH;

    sidebar.style.display = "block";
    sidebar.style.width = width + "px";

    // Available space after sidebar
    const availableWidth = window.innerWidth - width;

    // Keep form content centered in available space
    const contentWidth = Math.min(
        980,
        Math.max(0, availableWidth - 32)
    );

    const leftPosition = width +
        (availableWidth - contentWidth) / 2;

    main.style.width = contentWidth + "px";
    main.style.maxWidth = "none";

    main.style.marginLeft = leftPosition + "px";
    main.style.marginRight = "0";

    main.style.paddingTop = "";

    // Header title
    sidebarTitle.classList.toggle("w3-hide", collapsed);

    // Navigation labels
    sidebar.querySelectorAll(".sidebar-label").forEach(label => {
        label.classList.toggle("w3-hide", collapsed);
    });

    // Toggle icon
    desktopToggle.textContent = collapsed ? "☰" : "✕";

    desktopToggle.setAttribute(
        "aria-label",
        collapsed ? "Expand sidebar" : "Collapse sidebar"
    );

    desktopToggle.setAttribute(
        "title",
        collapsed ? "Expand sidebar" : "Collapse sidebar"
    );
}

    desktopToggle.addEventListener("click", function () {

        if (mobileScreen.matches) {
            return;
        }

        collapsed = !collapsed;

        setDesktopSidebar();

    });

    // ======================================
    // MOBILE SIDEBAR
    // ======================================

    function openMobileSidebar() {

        mobileOpen = true;
        document.body.style.removeProperty("padding-top");

        // Hide the empty mobile navigation bar while drawer is open
        if (mobileTopBar) {
            mobileTopBar.classList.add("w3-hide");
        }

        sidebar.style.display = "block";
        sidebar.style.width = EXPANDED_WIDTH + "px";
        sidebar.style.height = "100%";

        // Show mobile close button
        mobileButton.classList.add("w3-hide");
        desktopToggle.classList.add("w3-hide");
        mobileClose.classList.remove("w3-hide");

        // Show overlay
        overlay.classList.remove("w3-hide");
        overlay.setAttribute("aria-hidden", "false");

        mobileButton.setAttribute("aria-expanded", "true");

        // Show full sidebar content
        sidebarTitle.classList.remove("w3-hide");

        sidebar.querySelectorAll(".sidebar-label").forEach(label => {
            label.classList.remove("w3-hide");
        });

        mobileClose.focus();
    }

    function closeMobileSidebar() {

        mobileOpen = false;
        document.body.style.setProperty(
    "padding-top",
    "52px",
    "important"
);

        // Restore mobile navigation bar
        if (mobileTopBar) {
            mobileTopBar.classList.remove("w3-hide");
        }

        sidebar.style.display = "none";

        overlay.classList.add("w3-hide");
        overlay.setAttribute("aria-hidden", "true");

        // Restore hamburger
        mobileButton.classList.remove("w3-hide");
        mobileButton.setAttribute("aria-expanded", "false");

        mobileClose.classList.add("w3-hide");

        mobileButton.focus();
    }

    mobileButton.addEventListener("click", openMobileSidebar);

    mobileClose.addEventListener("click", closeMobileSidebar);

    overlay.addEventListener("click", closeMobileSidebar);

    // Close menu after selecting a form
    sidebar.querySelectorAll("nav a").forEach(link => {

        link.addEventListener("click", function () {

            if (mobileScreen.matches) {
                closeMobileSidebar();
            }

        });

    });

    // ======================================
    // KEYBOARD SUPPORT
    // ======================================

    document.addEventListener("keydown", function (event) {

        if (event.key === "Escape" && mobileOpen) {
            closeMobileSidebar();
        }

    });

    // ======================================
    // RESPONSIVE SCREEN HANDLING
    // ======================================

    function updateLayout() {

        if (mobileScreen.matches) {

            document.body.style.setProperty(
                "padding-top",
                "52px",
                "important"
            );

            // Mobile: hidden by default
            sidebar.style.display = "none";
            sidebar.style.width = EXPANDED_WIDTH + "px";

            main.style.marginLeft = "0";
            main.style.marginRight = "0";
            main.style.width = "auto";
            main.style.maxWidth = "980px";
            // main.style.paddingTop = "68px";

            overlay.classList.add("w3-hide");
            overlay.setAttribute("aria-hidden", "true");

            // Show hamburger
            mobileButton.classList.remove("w3-hide");
            mobileButton.setAttribute("aria-expanded", "false");

            // Hide both sidebar header buttons initially
            desktopToggle.classList.add("w3-hide");
            mobileClose.classList.add("w3-hide");

            mobileOpen = false;

        } else {

            // Desktop / Tablet
            mobileOpen = false;

            overlay.classList.add("w3-hide");
            overlay.setAttribute("aria-hidden", "true");

            mobileButton.classList.add("w3-hide");
            mobileClose.classList.add("w3-hide");

            desktopToggle.classList.remove("w3-hide");

            setDesktopSidebar();

        }

    }

    // Handle window resize
    window.addEventListener("resize", function () {
        if (!mobileScreen.matches) {
            setDesktopSidebar();
        }
    });

    // Handle switching between mobile and desktop
    mobileScreen.addEventListener("change", updateLayout);

    // Initial setup
    updateLayout();

})();
