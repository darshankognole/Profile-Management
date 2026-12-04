
<?php
/**
 * Reusable Responsive Sidebar Component
 *
 * Optional:
 * $activePage
 */

$activePage = $activePage ?? '';

$menuItems = [
    [
        'name' => 'Profile',
        'icon' => '👤',
        'url' => 'profile.php',
        'key' => 'profile'
    ],
    [
        'name' => 'MDM',
        'icon' => '🏢',
        'url' => 'mdm.php',
        'key' => 'mdm'
    ],
    [
        'name' => 'Other Forms',
        'icon' => '📄',
        'url' => 'other-form.php',
        'key' => 'other'
    ]
];
?>

<!-- Sidebar -->
<aside
    id="appSidebar"
    class="w3-sidebar w3-bar-block w3-white w3-card"
    style="width:260px; z-index:5;">

    <!-- Sidebar Header -->
    <div
        class="w3-padding w3-border-bottom"
        style="display:flex; align-items:center; justify-content:space-between; min-height:64px;">

        <!-- Title -->
        <span
            id="sidebarTitle"
            class="w3-large"
            style="font-weight:600; white-space:nowrap;">
            My Forms
        </span>

        <!-- Desktop Collapse / Expand Button -->
        <button
            type="button"
            id="sidebarToggle"
            class="w3-button w3-round w3-hover-light-grey"
            style="min-width:40px; height:40px; padding:8px;"
            aria-label="Collapse sidebar"
            title="Collapse sidebar">
            ✕
        </button>

        <!-- Mobile Close Button -->
        <button
            type="button"
            id="sidebarMobileClose"
            class="w3-button w3-round w3-hover-light-grey w3-hide"
            style="min-width:40px; height:40px; padding:8px;"
            aria-label="Close sidebar"
            title="Close sidebar">
            ✕
        </button>

    </div>

    <!-- Navigation -->
    <nav
        class="w3-bar-block w3-padding-small"
        aria-label="Forms navigation">

        <?php foreach ($menuItems as $item): ?>

            <?php $isActive = $activePage === $item['key']; ?>

            <a
                href="<?php echo htmlspecialchars($item['url'], ENT_QUOTES, 'UTF-8'); ?>"
                class="w3-bar-item w3-button w3-round w3-margin-bottom
                <?php echo $isActive ? 'w3-blue' : 'w3-hover-light-grey'; ?>"
                title="<?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>"
                aria-label="<?php echo htmlspecialchars($item['name'], ENT_QUOTES, 'UTF-8'); ?>"
                <?php echo $isActive ? 'aria-current="page"' : ''; ?>>

                <span class="w3-large" aria-hidden="true">
                    <?php echo $item['icon']; ?>
                </span>

                <span class="sidebar-label w3-margin-left">
                    <?php echo htmlspecialchars(
                        $item['name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ); ?>
                </span>

            </a>

        <?php endforeach; ?>

    </nav>

</aside>

<!-- Mobile Hamburger Button
<button
    type="button"
    id="mobileMenuButton"
    class="w3-button w3-white w3-card w3-round w3-hide-medium w3-hide-large"
    style="position:fixed; top:12px; left:12px; z-index:6; width:42px; height:42px;"
    aria-label="Open navigation menu"
    aria-expanded="false"
    aria-controls="appSidebar">

    <span class="w3-xlarge" aria-hidden="true">☰</span>

</button> -->

<!-- Mobile Navigation Bar -->
<div
    id="mobileTopBar"
    class="w3-white w3-border-bottom w3-hide-medium w3-hide-large"
    style="
        position:fixed;
        top:0;
        left:0;
        width:100%;
        height:52px;
        z-index:6;
    ">

    <button
        type="button"
        id="mobileMenuButton"
        class="w3-button w3-white w3-hover-light-grey"
        style="height:52px; width:52px;"
        aria-label="Open navigation menu"
        aria-expanded="false"
        aria-controls="appSidebar">

        <span class="w3-xlarge" aria-hidden="true">☰</span>

    </button>

</div>

<!-- Mobile Overlay -->
<div
    id="sidebarOverlay"
    class="w3-overlay w3-hide"
    style="z-index:4;"
    aria-hidden="true">
</div>
