// College Data Management
let allColleges = [];
let cities = new Set();

// DOM Elements
const collegeGrid = document.getElementById('collegeGrid');
const loadingState = document.getElementById('loadingState');
const errorState = document.getElementById('errorState');
const noResults = document.getElementById('noResults');
const retryButton = document.getElementById('retryButton');
const searchInput = document.getElementById('searchInput');
const typeFilter = document.getElementById('typeFilter');
const cityFilter = document.getElementById('cityFilter');
const courseFilter = document.getElementById('courseFilter');

// Popup Elements
const collegePopup = document.getElementById('collegePopup');
const closePopup = document.getElementById('closePopup');
const popupImage = document.getElementById('popupImage');
const popupBadge = document.getElementById('popupBadge');
const popupTitle = document.getElementById('popupTitle');
const popupLocation = document.getElementById('popupLocation');
const popupType = document.getElementById('popupType');
const popupAddress = document.getElementById('popupAddress');
const popupEmail = document.getElementById('popupEmail');
const popupContact = document.getElementById('popupContact');
const popupAbout = document.getElementById('popupAbout');
const popupCourses = document.getElementById('popupCourses');
const userCourse = document.getElementById('userCourse');
const contactForm = document.getElementById('contactForm');

// ✅ List of all JSON files
const jsonFiles = [
    "government.json",
    "private.json",
    // aur bhi ho to yaha add karo
];

// Fetch college data from all JSON files
async function fetchCollegeData() {
    try {
        loadingState.style.display = 'block';
        errorState.style.display = 'none';
        collegeGrid.innerHTML = '';

        // Fetch all JSON files
        const responses = await Promise.all(jsonFiles.map(file => fetch(file)));

        // Agar koi bhi file fetch fail ho gayi
        responses.forEach(res => {
            if (!res.ok) throw new Error(`Failed to fetch ${res.url}`);
        });

        // Parse sabka JSON
        const dataArrays = await Promise.all(responses.map(res => res.json()));

        // ✅ Combine all data in one array
        allColleges = dataArrays.flat();

        // Extract unique cities
        cities = new Set(allColleges.map(college => college.city));

        // Populate city filter
        populateCityFilter();

        // Display all colleges
        displayColleges(allColleges);

        loadingState.style.display = 'none';
    } catch (error) {
        console.error('Error fetching college data:', error);
        loadingState.style.display = 'none';
        errorState.style.display = 'block';
    }
}

// Populate city filter dropdown
function populateCityFilter() {
    cityFilter.innerHTML = '<option value="all">All Cities</option>';
    cities.forEach(city => {
        const option = document.createElement('option');
        option.value = city;
        option.textContent = city;
        cityFilter.appendChild(option);
    });
}

// Display colleges in the grid
function displayColleges(colleges) {
    collegeGrid.innerHTML = '';

    if (colleges.length === 0) {
        noResults.style.display = 'block';
        return;
    }

    noResults.style.display = 'none';

    colleges.forEach(college => {
        const collegeCard = document.createElement('div');
        collegeCard.className = 'college-card';
        collegeCard.setAttribute('data-id', college.id);

        // ✅ Agar image missing ho to fallback lagao
        const imageSrc = college.image
            ? college.image.replace(/ /g, '%20') // space fix
            : 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80';

        collegeCard.innerHTML = `
                    <span class="college-badge ${college.type ? college.type.toLowerCase() : 'unknown'}-badge">
                        ${college.type || 'Unknown'}
                    </span>
                    <div class="card-img">
                        <img src="${imageSrc}" alt="${college.name}">
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">${college.name}</h3>
                        <p class="card-location"><i class="fas fa-map-marker-alt"></i> ${college.city}</p>
                        
                        <p class="card-description">${college.details || ''}</p>
                        
                        <div class="card-actions">
                            <button class="btn view-details-btn">View Details</button>
                        </div>
                    </div>
                `;

        collegeGrid.appendChild(collegeCard);
    });

    // Add event listeners to the view details buttons
    document.querySelectorAll('.view-details-btn').forEach(button => {
        button.addEventListener('click', function () {
            const collegeCard = this.closest('.college-card');
            const collegeId = collegeCard.getAttribute('data-id');
            const college = allColleges.find(c => c.id == collegeId);
            showCollegeDetails(college);
        });
    });
}

// Show college details in popup
function showCollegeDetails(college) {
    // Set popup content
    popupImage.src = college.image || 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1170&q=80';
    popupImage.alt = college.name;

    popupBadge.textContent = college.type;
    popupBadge.className = `college-detail-badge ${college.type ? college.type.toLowerCase() : 'unknown'}-badge`;

    popupTitle.textContent = college.name;
    popupLocation.textContent = college.city;
    popupType.textContent = college.type;
    popupAddress.textContent = college.address || 'N/A';
    popupEmail.textContent = college.email || 'N/A';
    popupContact.textContent = college.contact || 'N/A';
    popupAbout.textContent = college.details || 'No description available.';

    // Populate courses
    popupCourses.innerHTML = '';
    if (college.courses && college.courses.length > 0) {
        college.courses.forEach(course => {
            const coursePill = document.createElement('span');
            coursePill.className = 'course-pill';
            coursePill.textContent = course;
            popupCourses.appendChild(coursePill);
        });
    } else {
        popupCourses.innerHTML = '<p>No courses listed.</p>';
    }

    // Populate course dropdown in contact form
    userCourse.innerHTML = '';
    if (college.courses && college.courses.length > 0) {
        college.courses.forEach(course => {
            const option = document.createElement('option');
            option.value = course;
            option.textContent = course;
            userCourse.appendChild(option);
        });
    } else {
        const option = document.createElement('option');
        option.value = 'general';
        option.textContent = 'General Inquiry';
        userCourse.appendChild(option);
    }

    // Show the popup
    collegePopup.classList.add('active');
    document.body.style.overflow = 'hidden'; // Prevent scrolling
}

// Close popup
function closeCollegePopup() {
    collegePopup.classList.remove('active');
    document.body.style.overflow = ''; // Re-enable scrolling
}

// Handle contact form submission
function handleContactFormSubmit(e) {
    e.preventDefault();

    const formData = {
        name: document.getElementById('userName').value,
        email: document.getElementById('userEmail').value,
        phone: document.getElementById('userPhone').value,
        course: document.getElementById('userCourse').value,
        message: document.getElementById('userMessage').value,
        college: popupTitle.textContent
    };

    // Here you would typically send this data to a server
    console.log('Form submitted:', formData);

    // Show success message
    alert('Thank you for your inquiry! We will contact you soon.');

    // Reset form and close popup
    contactForm.reset();
    closeCollegePopup();
}

// Filter colleges based on search and filters
function filterColleges() {
    const searchTerm = searchInput.value.toLowerCase();
    const typeValue = typeFilter.value;
    const cityValue = cityFilter.value;
    const courseValue = courseFilter.value;

    const filteredColleges = allColleges.filter(college => {
        // Search term filter (name or city)
        const matchesSearch = searchTerm === '' ||
            (college.name && college.name.toLowerCase().includes(searchTerm)) ||
            (college.city && college.city.toLowerCase().includes(searchTerm));

        // Type filter
        const matchesType = typeValue === 'all' || college.type === typeValue;

        // City filter
        const matchesCity = cityValue === 'all' || college.city === cityValue;

        // Course filter (safe check)
        const matchesCourse = courseValue === 'all' ||
            (Array.isArray(college.courses) && college.courses.includes(courseValue));

        return matchesSearch && matchesType && matchesCity && matchesCourse;
    });

    displayColleges(filteredColleges);
}

// Event listeners for search and filters
searchInput.addEventListener('input', filterColleges);
typeFilter.addEventListener('change', filterColleges);
cityFilter.addEventListener('change', filterColleges);
courseFilter.addEventListener('change', filterColleges);
retryButton.addEventListener('click', fetchCollegeData);

// Event listeners for popup
closePopup.addEventListener('click', closeCollegePopup);
collegePopup.addEventListener('click', function (e) {
    if (e.target === collegePopup) {
        closeCollegePopup();
    }
});

// Event listener for contact form
contactForm.addEventListener('submit', handleContactFormSubmit);

// Initial data fetch
fetchCollegeData();
