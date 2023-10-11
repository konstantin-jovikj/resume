
$(document).ready(function() {
    // Get the current page's hash (fragment identifier)
    var currentHash = window.location.hash;

    // Function to handle link clicks and add the "active" class
    function handleLinkClick(event) {
        // Prevent the default link behavior (e.g., navigating to a new page)
        event.preventDefault();

        // Remove the "active" class from all menu links
        $(".navbar-nav a").removeClass("active");

        // Add the "active" class to the clicked link
        $(this).addClass("active");

        // Optionally, you can update the URL hash if needed
        window.location.hash = $(this).attr("href");
    }

    // Attach the click event handler to your links
    $(".navbar-nav a").on("click", handleLinkClick);

    // Check if the current page's hash matches the link's href attribute
    if (currentHash === "#resume") {
        $("#resumeLink").addClass("active");
    } else if (currentHash === "#contact") {
        $("#contactLink").addClass("active");
    } else if (currentHash === "#home") {
        $("#homeLink").addClass("active");
    }
});
