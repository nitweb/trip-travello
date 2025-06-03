document.addEventListener('DOMContentLoaded', function () {
    const thumbs = document.querySelectorAll('#galleryThumbs img');
    const mainImg = document.getElementById('mainGalleryImage');
    const thumbContainer = document.getElementById('galleryThumbs');
    const thumbNavUp = document.getElementById('thumbNavUp');
    const thumbNavDown = document.getElementById('thumbNavDown');
    let currentIndex = 0;

    // Initialize - find which thumbnail is active
    thumbs.forEach((thumb, index) => {
        if (thumb.classList.contains('active')) {
            currentIndex = index;
        }
    });

    // Function to change image with fade animation
    function changeImage(newIndex) {
        // Handle infinite looping
        if (newIndex < 0) {
            newIndex = thumbs.length - 1; // Loop to last image
        } else if (newIndex >= thumbs.length) {
            newIndex = 0; // Loop to first image
        }

        // Add fade-out class
        mainImg.classList.add('fade-out');

        // After fade out completes, change image and fade in
        setTimeout(() => {
            // Remove active from all
            thumbs.forEach(t => t.classList.remove('active'));
            // Set active
            thumbs[newIndex].classList.add('active');
            // Change main image
            mainImg.src = thumbs[newIndex].getAttribute('data-large');
            mainImg.alt = thumbs[newIndex].alt.replace('Thumb', 'Large');

            // Remove fade-out class to trigger fade-in
            mainImg.classList.remove('fade-out');

            // Update current index
            currentIndex = newIndex;

            // Scroll the thumbnail into view if needed
            thumbs[newIndex].scrollIntoView({
                behavior: 'smooth',
                block: 'nearest',
                inline: 'nearest'
            });
        }, 300);
    }

    // Handle thumbnail clicks
    thumbs.forEach(function (thumb, index) {
        thumb.addEventListener('click', function () {
            changeImage(index);
        });
    });

    // Handle up arrow click - move to previous image (with loop)
    thumbNavUp.addEventListener('click', function () {
        changeImage(currentIndex - 1);
    });

    // Handle down arrow click - move to next image (with loop)
    thumbNavDown.addEventListener('click', function () {
        changeImage(currentIndex + 1);
    });

    // Optional: Handle See All button click
    const seeAllBtn = document.querySelector('.see-all-btn');
    if (seeAllBtn) {
        seeAllBtn.addEventListener('click', function () {
            // Implement your "See All" functionality here
            console.log('See All clicked');
        });
    }
});