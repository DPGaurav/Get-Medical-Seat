<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Medical Seat</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="./assets/style.css">
    <link rel="stylesheet" href="./assets/college.css">
    <style>
        /* Popup Styles */
        .popup-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
            padding: 1rem;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .popup-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .popup-content {
            background-color: var(--white);
            border-radius: 12px;
            width: 100%;
            max-width: 900px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            transform: scale(0.9);
            transition: transform 0.3s ease;
        }

        .popup-overlay.active .popup-content {
            transform: scale(1);
        }

        .popup-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0, 0, 0, 0.2);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            z-index: 10;
            font-size: 1.2rem;
            transition: background 0.3s ease;
        }

        .popup-close:hover {
            background: rgba(0, 0, 0, 0.4);
        }

        .college-detail-header {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .college-detail-header img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .college-detail-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .college-detail-content {
            padding: 2rem;
        }

        .college-detail-title {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: var(--text);
            border-bottom: 2px solid var(--primary);
            padding-bottom: 0.5rem;
        }

        .college-detail-location {
            color: var(--text-light);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
        }

        .college-detail-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
            background-color: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
        }

        .info-group h4 {
            color: var(--text-light);
            margin-bottom: 0.5rem;
            font-size: 1rem;
        }

        .info-group p {
            color: var(--text);
            font-size: 1.1rem;
        }

        .courses-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }

        .course-pill {
            background-color: #e0f0ff;
            color: #1a5fb4;
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.9rem;
        }

        .contact-form {
            background-color: #f8f9fa;
            border-radius: 10px;
            padding: 2rem;
            margin-top: 2rem;
        }

        .contact-form h3 {
            margin-bottom: 1.5rem;
            color: var(--text);
            text-align: center;
            border-bottom: 2px solid var(--primary);
            padding-bottom: 0.5rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--text-light);
            font-weight: 600;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
        }

        .form-group textarea {
            min-height: 120px;
            resize: vertical;
        }

        .submit-btn {
            background-color: var(--primary);
            color: var(--white);
            border: none;
            padding: 1rem 2rem;
            border-radius: 6px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            display: block;
            margin: 0 auto;
            transition: background-color 0.3s ease;
        }

        .submit-btn:hover {
            background-color: var(--accent);
        }

        .form-message {
            text-align: center;
            margin-top: 1rem;
            padding: 1rem;
            border-radius: 6px;
            display: none;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            display: block;
        }

        .error-msg {
            background-color: #f8d7da;
            color: #721c24;
            display: block;
        }


        @media (max-width: 768px) {
            .filters-container {
                grid-template-columns: 1fr;
            }
            
            .college-detail-info {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <?php include(__DIR__ . "/includes/header.php"); ?>

    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>Find Your Medical College</h1>
            <p>Discover the best medical colleges tailored to your educational needs and career aspirations</p>
        </div>
    </div>

    <!-- Colleges Page -->
    <section class="colleges-page">
        <div class="container">
            <h2 class="section-title">Medical Colleges Directory</h2>

            <!-- Search and Filter Section -->
            <div class="search-section">
                <div class="search-header">
                    <h2>Find Your Perfect College</h2>
                    <p>Use our advanced filters to find medical colleges that match your criteria</p>
                </div>

                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" id="searchInput"
                        placeholder="Search by college name or city...">
                </div>

                <div class="filters-container">
                    <div class="filter-group">
                        <label class="filter-label"><i class="fas fa-university"></i> College Type</label>
                        <select class="filter-select" id="typeFilter">
                            <option value="all">All Types</option>
                            <option value="Government">Government</option>
                            <option value="Private">Private</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label"><i class="fas fa-map-marker-alt"></i> City</label>
                        <select class="filter-select" id="cityFilter">
                            <option value="all">All Cities</option>
                            <!-- Cities will be populated dynamically -->
                        </select>
                    </div>

                    <div class="filter-group">
                        <label class="filter-label"><i class="fas fa-graduation-cap"></i> Courses</label>
                        <select class="filter-select" id="courseFilter">
                            <option value="all">All Courses</option>
                            <option value="MBBS">MBBS</option>
                            <option value="MD">MD</option>
                            <option value="BDS">BDS</option>
                            <option value="BPT">BPT</option>
                            <option value="BHMS">BHMS</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Loading State -->
            <div class="loading" id="loadingState">
                <i class="fas fa-spinner fa-spin"></i>
                <h3>Loading Colleges Data...</h3>
                <p>Please wait while we fetch the latest college information</p>
            </div>

            <!-- Error State -->
            <div class="error" id="errorState" style="display: none;">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Unable to Load Data</h3>
                <p>There was an error loading the college data. Please try again later.</p>
                <button class="btn" id="retryButton">Retry</button>
            </div>

            <!-- No Results State -->
            <div class="no-results" id="noResults" style="display: none;">
                <i class="fas fa-search"></i>
                <h3>No Colleges Found</h3>
                <p>Try adjusting your search or filters to find what you're looking for</p>
            </div>

            <!-- College Grid -->
            <div class="college-grid" id="collegeGrid">
                <!-- Colleges will be populated dynamically -->
            </div>
        </div>
    </section>

    <!-- College Detail Popup -->
    <div class="popup-overlay" id="collegePopup">
        <div class="popup-content">
            <div class="popup-close" id="closePopup">
                <i class="fas fa-times"></i>
            </div>
            
            <div class="college-detail-header">
                <img id="popupImage" src="" alt="College Image">
                <span class="college-detail-badge government-badge" id="popupBadge">Government</span>
            </div>
            
            <div class="college-detail-content">
                <h2 class="college-detail-title" id="popupTitle">College Name</h2>
                <p class="college-detail-location"><i class="fas fa-map-marker-alt"></i> <span id="popupLocation">City, State</span></p>
                
                <div class="college-detail-info">
                    <div class="info-group">
                        <h4>College Type</h4>
                        <p id="popupType">Government</p>
                    </div>
                    
                    <div class="info-group">
                        <h4>Address</h4>
                        <p id="popupAddress">College address information</p>
                    </div>
                    
                    <div class="info-group">
                        <h4>Contact Email</h4>
                        <p id="popupEmail">contact@college.edu</p>
                    </div>
                    
                    <div class="info-group">
                        <h4>Contact Number</h4>
                        <p id="popupContact">+91 1234567890</p>
                    </div>
                </div>
                
                <div class="info-group">
                    <h4>About</h4>
                    <p id="popupAbout">Detailed description about the college...</p>
                </div>
                
                <div class="info-group">
                    <h4>Available Courses</h4>
                    <div class="courses-list" id="popupCourses">
                        <!-- Courses will be added here dynamically -->
                    </div>
                </div>
                
                <div class="contact-form">
                    <h3>Contact This College</h3>
                    <form id="contactForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="userName">Your Name</label>
                                <input type="text" id="userName" required>
                            </div>
                            <div class="form-group">
                                <label for="userEmail">Your Email</label>
                                <input type="email" id="userEmail" required>
                            </div>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="userPhone">Phone Number</label>
                                <input type="tel" id="userPhone" required>
                            </div>
                            <div class="form-group">
                                <label for="userCourse">Course Interested In</label>
                                <select id="userCourse">
                                    <!-- Options will be added dynamically -->
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label for="userMessage">Message</label>
                            <textarea id="userMessage" placeholder="Tell us about your query or requirements..." required></textarea>
                        </div>
                        
                        <button type="submit" class="submit-btn">Submit Inquiry</button>
                        
                        <div id="formMessage" class="form-message"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>

      <?php include(__DIR__ . "/includes/footer.php"); ?>

    <script>
        // College Data Management
        let allColleges = [];
        let cities = new Set();
        let currentCollege = null;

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
        const formMessage = document.getElementById('formMessage');

        // ✅ List of all JSON files
        const jsonFiles = [
            "government.json",
            "private.json",
            // Add more files if needed
        ];

        // Google Apps Script Web App URL (replace with your own)
        const scriptURL = 'https://script.google.com/macros/s/AKfycbzm_0CL337C8PbXWjWu2ZymyUWx2UAMDwErertOBTMJl1bEUyta6Ya5lbHrFkz8da0/exec';

        // Fetch college data from all JSON files
        async function fetchCollegeData() {
            try {
                loadingState.style.display = 'block';
                errorState.style.display = 'none';
                collegeGrid.innerHTML = '';

                // Fetch all JSON files
                const responses = await Promise.all(jsonFiles.map(file => fetch(file)));

                // Check if any file failed to fetch
                responses.forEach(res => {
                    if (!res.ok) throw new Error(`Failed to fetch ${res.url}`);
                });

                // Parse all JSON responses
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
                button.addEventListener('click', function() {
                    const collegeCard = this.closest('.college-card');
                    const collegeId = collegeCard.getAttribute('data-id');
                    const college = allColleges.find(c => c.id == collegeId);
                    showCollegeDetails(college);
                });
            });
        }

        // Show college details in popup
        function showCollegeDetails(college) {
            currentCollege = college;
            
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
            
            // Reset form message
            formMessage.className = 'form-message';
            formMessage.style.display = 'none';
            formMessage.textContent = '';
            
            // Show the popup
            collegePopup.classList.add('active');
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }

        // Close popup
        function closeCollegePopup() {
            collegePopup.classList.remove('active');
            document.body.style.overflow = ''; // Re-enable scrolling
            currentCollege = null;
        }

        // Handle contact form submission
        async function handleContactFormSubmit(e) {
            e.preventDefault();
            
            const submitBtn = document.querySelector('.submit-btn');
            const originalBtnText = submitBtn.textContent;
            
            try {
                submitBtn.textContent = 'Submitting...';
                submitBtn.disabled = true;
                
                const formData = {
                    name: document.getElementById('userName').value,
                    email: document.getElementById('userEmail').value,
                    phone: document.getElementById('userPhone').value,
                    course: document.getElementById('userCourse').value,
                    message: document.getElementById('userMessage').value,
                    college: currentCollege.name,
                    collegeType: currentCollege.type,
                    timestamp: new Date().toLocaleString()
                };
                
                // Send data to Google Sheets
                const response = await fetch(scriptURL, {
                    method: 'POST',
                    mode: 'no-cors',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(formData)
                });
                
                // Show success message
                formMessage.textContent = 'Thank you for your inquiry! We will contact you soon.';
                formMessage.className = 'form-message success';
                formMessage.style.display = 'block';
                
                // Reset form
                contactForm.reset();
                
                // Close popup after 2 seconds
                setTimeout(() => {
                    closeCollegePopup();
                }, 2000);
                
            } catch (error) {
                console.error('Error submitting form:', error);
                formMessage.textContent = 'There was an error submitting your form. Please try again.';
                formMessage.className = 'form-message error-msg';
                formMessage.style.display = 'block';
            } finally {
                submitBtn.textContent = originalBtnText;
                submitBtn.disabled = false;
            }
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
        collegePopup.addEventListener('click', function(e) {
            if (e.target === collegePopup) {
                closeCollegePopup();
            }
        });
        
        // Event listener for contact form
        contactForm.addEventListener('submit', handleContactFormSubmit);

        // Initial data fetch
        fetchCollegeData();
    </script>
    <script src="./assets/script/script.js"></script>
</body>
</html>