// // Custom JavaScript for Header - FIXED VERSION
// document.addEventListener('DOMContentLoaded', function() {
//     // Add active class to current page
//     const currentLocation = window.location.href;
//     const navLinks = document.querySelectorAll('.nav-link');
    
//     navLinks.forEach(link => {
//         if(link.href === currentLocation) {
//             link.classList.add('active');
//         }
//     });
    
//     // REMOVED the custom dropdown handling - let Bootstrap handle it completely
// });

// // Footer dropdown for mobile
// document.addEventListener("DOMContentLoaded", function() {
//     if (window.innerWidth <= 767) {
//         const footerHeaders = document.querySelectorAll(".footer h5");

//         footerHeaders.forEach(header => {
//             header.addEventListener("click", () => {
//                 header.classList.toggle("active");
//                 const links = header.nextElementSibling;
//                 if (links) links.classList.toggle("show");
//             });
//         });
//     }
// });