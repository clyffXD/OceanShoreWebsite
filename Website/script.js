document.addEventListener('DOMContentLoaded', function() {
    const sidebarLinks = document.querySelectorAll('.sidebar-menu a');
    const sections = document.querySelectorAll('.section');




    // Function to activate the clicked section
    function activateSection(event) {
        // Remove 'active' class from all sidebar links
        sidebarLinks.forEach(link => link.classList.remove('active'));



        // Add 'active' class to the clicked link
        event.target.classList.add('active');



        // Hide all sections
        sections.forEach(section => section.classList.remove('active'));



        // Show the corresponding section based on the 'data-section' attribute
        const sectionId = event.target.getAttribute('data-section');
        const sectionToActivate = document.getElementById(sectionId);
        sectionToActivate.classList.add('active');
    }



    // Add event listeners to all sidebar links
    sidebarLinks.forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent the default anchor behavior
            activateSection(event);
        });
    });
});