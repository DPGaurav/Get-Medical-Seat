<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Medical Seat-Courses</title>
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
        <link rel="stylesheet" href="./assets/style.css">
        <link rel="stylesheet" href="./assets/collage.css">
        <link rel="stylesheet" href="./assets/About.css">
</head>

<body>

    <?php include(__DIR__ . "/includes/header.php"); ?>

 <!-- Page Header -->

    <div class="page-header">
        <div class="container">
            <h1>Course Explorer</h1>
            <p>Discover our Undergraduate and Postgraduate programs</p>
        </div>
    </div>

    <div class="container">
        <section id="ug-courses">
            <h2 class="section-title">Undergraduate Programs</h2>
            <div class="courses-container" id="ug-container">
                <!-- UG courses will be loaded here -->
            </div>
        </section>

        <section id="pg-courses">
            <h2 class="section-title">Postgraduate Programs</h2>
            <div class="courses-container" id="pg-container">
                <!-- PG courses will be loaded here -->
            </div>
        </section>
    </div>

    <div class="modal" id="courseModal">
        <div class="modal-content">
            <span class="close-btn" id="closeModal">&times;</span>
            <div class="modal-header">
                <h2 class="modal-title" id="modalCourseName"></h2>
            </div>
            <div class="modal-body">
                <div class="detail-section">
                    <h3>Course Description</h3>
                    <p id="modalCourseDesc"></p>
                </div>
                <div class="detail-section">
                    <h3>Eligibility Criteria</h3>
                    <div class="eligibility-criteria" id="modalEligibility">
                        <!-- Eligibility criteria will be loaded here -->
                    </div>
                </div>
                <div class="detail-section" id="additionalDetails">
                    <!-- Additional details will be loaded here -->
                </div>
            </div>
            <div class="modal-footer">
                <a href="College.php" class="college-link" id="collegePageLink" target="_blank">Go to College Page</a>
            </div>
        </div>
    </div>

    <?php include(__DIR__ . "/includes/footer.php");?>

    <script>
        // Sample JSON data(in a real scenario, this would be loaded from external files)
        const ugData = [
            {
                "name": "MBBS (Bachelor of Medicine & Bachelor of Surgery)",
                "shortDesc": "Undergraduate degree in modern medicine and surgery.",
                "fullDesc": "MBBS is a 5.5-year undergraduate program including 4.5 years of academic study and 1 year of compulsory rotating internship. It trains students in clinical skills, modern medicine, and surgery.",
                "eligibility": {
                    "Qualification": "10+2 with Physics, Chemistry, Biology & English",
                    "Minimum Marks": "50% aggregate (General), 40% (SC/ST/OBC), 45% (PwD)",
                    "Exam": "NEET-UG",
                    "Age Limit": "Minimum 17 years",
                    "Nationality": "Indian nationals, NRIs, OCIs, PIOs, Foreign Nationals"
                },
                "duration": "5.5 years (4.5 years academic + 1 year internship)",
                "collegeLink": "College.php",
                "courseStructure": {
                    "Year 1": "Anatomy, Physiology, Biochemistry",
                    "Year 2": "Pathology, Pharmacology, Microbiology, Forensic Medicine",
                    "Year 3": "Community Medicine, Ophthalmology, ENT, Clinical Postings",
                    "Year 4": "General Medicine, Surgery, Pediatrics, Obstetrics & Gynecology",
                    "Internship": "Compulsory clinical rotation across departments"
                },
                "internship": "1 year compulsory rotating internship",
                "criteria": {
                    "Attendance": "75% theory, 80% practical",
                    "Exams": "University exams + internal assessment",
                    "Thesis": "Not required",
                    "Passing Marks": "50% minimum",
                    "Registration": "State Medical Council/NMC",
                }
            },
            {
                "name": "BAMS (Bachelor of Ayurvedic Medicine & Surgery)",
                "shortDesc": "Undergraduate degree in Ayurveda combining traditional and modern medicine.",
                "fullDesc": "BAMS is a 5.5-year course that integrates Ayurvedic concepts with modern medical knowledge. It includes herbal medicine, anatomy, physiology, and Panchakarma therapy along with a 1-year internship.",
                "eligibility": {
                    "Qualification": "10+2 with PCB & English",
                    "Minimum Marks": "50% aggregate (General), 40% (SC/ST/OBC), 45% (PwD)",
                    "Exam": "NEET-UG",
                    "Age Limit": "Minimum 17 years",
                    "Nationality": "Indian nationals, NRIs, OCIs, PIOs, Foreign Nationals"
                },
                "duration": "5.5 years (4.5 years academic + 1 year internship)",
                "collegeLink": "College.php",
                "courseStructure": {
                    "Year 1": "Ayurvedic Anatomy, Physiology, Sanskrit, Padarth Vigyan",
                    "Year 2": "Dravyaguna, Rasashastra, Pathology, Toxicology",
                    "Year 3": "Kayachikitsa, Panchakarma, Stri Roga, Kaumarbhritya",
                    "Year 4": "Shalya Tantra, Shalakya Tantra, Research, Clinical Practice",
                    "Internship": "Training in Ayurvedic hospitals & Panchakarma centers"
                },
                "internship": "1 year compulsory internship in Ayurvedic hospitals",
                "criteria": {
                    "Attendance": "75% theory, 80% practical",
                    "Exams": "Annual theory + practical exams",
                    "Thesis": "Not required at UG level",
                    "Passing Marks": "50% minimum",
                    "Registration": "Ayurveda Council / CCIM"
                }
            },
            {
                "name": "BDS (Bachelor of Dental Surgery)",
                "shortDesc": "Undergraduate program in dentistry to become a qualified dental surgeon.",
                "fullDesc": "BDS is a 5-year program including a 1-year internship. It focuses on oral health, dental surgery, prosthodontics, orthodontics, and preventive dentistry.",
                "eligibility": {
                    "Qualification": "10+2 with PCB & English",
                    "Minimum Marks": "50% aggregate (General), 40% (SC/ST/OBC), 45% (PwD)",
                    "Exam": "NEET-UG",
                    "Age Limit": "Minimum 17 years",
                    "Nationality": "Indian nationals, NRIs, OCIs, PIOs, Foreign Nationals"
                },
                "duration": "5 years (4 years academic + 1 year internship)",
                "collegeLink": "College.php",
                "courseStructure": {
                    "Year 1": "Anatomy, Physiology, Dental Anatomy, Biochemistry",
                    "Year 2": "Pathology, Microbiology, Pharmacology, Pre-Clinical Dentistry",
                    "Year 3": "Oral Pathology, Orthodontics, Pedodontics, Community Dentistry",
                    "Year 4": "Prosthodontics, Oral Surgery, Conservative Dentistry, Clinical Training",
                    "Internship": "Practical training in dental departments"
                },
                "internship": "1 year compulsory rotating internship in dental colleges",
                "criteria": {
                    "Attendance": "75% theory, 80% practical",
                    "Exams": "Annual university exams",
                    "Thesis": "Not required",
                    "Passing Marks": "50% minimum",
                    "Registration": "Dental Council of India"
                }
            },
            {
                "name": "BPT (Bachelor of Physiotherapy)",
                "shortDesc": "Undergraduate program in physiotherapy and rehabilitation sciences.",
                "fullDesc": "BPT is a 4.5-year course including a 6-month internship. It trains students in rehabilitation, exercise therapy, orthopedics, neurology, and sports physiotherapy.",
                "eligibility": {
                    "Qualification": "10+2 with PCB",
                    "Minimum Marks": "50% aggregate",
                    "Exam": "Institutional/state-level entrance exams",
                    "Age Limit": "17–35 years",
                    "Nationality": "Indian nationals & Foreign Nationals"
                },
                "duration": "4.5 years (4 years academic + 6-month internship)",
                "collegeLink": "College.php",
                "courseStructure": {
                    "Year 1": "Anatomy, Physiology, Biochemistry, Basic Physiotherapy",
                    "Year 2": "Pathology, Pharmacology, Exercise Therapy, Electrotherapy",
                    "Year 3": "Orthopedics, Neurology, Sports Physiotherapy, Pediatrics",
                    "Year 4": "Advanced Clinical Training, Rehabilitation, Research Project",
                    "Internship": "Clinical practice in hospitals & rehab centers"
                },
                "internship": "6 months compulsory internship in hospitals/clinics",
                "criteria": {
                    "Attendance": "75% theory, 80% practical",
                    "Exams": "Semester/annual exams",
                    "Thesis": "Not mandatory at UG level",
                    "Passing Marks": "50% minimum",
                    "Registration": "Physiotherapy Council / RCI"
                }
            },
            {
                "name": "BHMS (Bachelor of Homeopathic Medicine & Surgery)",
                "shortDesc": "Undergraduate degree in Homeopathy and holistic medicine.",
                "fullDesc": "BHMS is a 5.5-year course including a 1-year internship. It provides training in homeopathic principles, materia medica, organon of medicine, repertory, and clinical practice.",
                "eligibility": {
                    "Qualification": "10+2 with PCB & English",
                    "Minimum Marks": "50% aggregate (General), 40% (SC/ST/OBC)",
                    "Exam": "NEET-UG",
                    "Age Limit": "Minimum 17 years",
                    "Nationality": "Indian nationals, NRIs, Foreign Nationals"
                },
                "duration": "5.5 years (4.5 years academic + 1 year internship)",
                "collegeLink": "College.php",
                "courseStructure": {
                    "Year 1": "Anatomy, Physiology, Biochemistry, Organon, Homeopathic Pharmacy",
                    "Year 2": "Pathology, Microbiology, Materia Medica, Repertory",
                    "Year 3": "Forensic Medicine, Surgery, Obstetrics & Gynecology, Clinical Homeopathy",
                    "Year 4": "Community Medicine, Advanced Homeopathy, Clinical Rotations",
                    "Internship": "Hands-on training in homeopathic hospitals/clinics"
                },
                "internship": "1 year compulsory internship in homeopathy hospitals",
                "criteria": {
                    "Attendance": "75% theory, 80% practical",
                    "Exams": "Annual exams + viva",
                    "Thesis": "Not required at UG level",
                    "Passing Marks": "50% minimum",
                    "Registration": "NCH / State Homeopathy Council"
                }
            }
        ];

        const pgData = [
            {
                "name": "MD/MS (Allopathy)",
                "shortDesc": "Postgraduate degrees in Medicine (MD) and Surgery (MS) after MBBS.",
                "fullDesc": "MD (Doctor of Medicine) and MS (Master of Surgery) are postgraduate programs pursued after MBBS. MD focuses on medical specializations, while MS focuses on surgical fields.",
                "eligibility": {
                    "Qualification": "MBBS from a recognized medical college/university",
                    "Minimum Marks": "50% aggregate",
                    "Exam": "NEET-PG or institutional exams",
                    "Internship": "1-year mandatory internship",
                    "Age Limit": "No general age limit (varies by institution)",
                    "Nationality": "Indian & Foreign nationals (as per rules)"
                },
                "duration": "3 years (MD/MS) + Internship",
                  "collegeLink": "College.php",
                "courseStructure": {
                    "Year 1": "Advanced Physiology, Pathology, Pharmacology, Research Methodology, Clinical Basics",
                    "Year 2": "Specialization-specific subjects (MD: Medicine, Pediatrics; MS: Surgery, Orthopedics, etc.)",
                    "Year 3": "Advanced specialization, clinical/surgical practice, research & dissertation"
                },
                "internship": "6 months – 1 year depending on institution",
                "criteria": {
                    "Attendance": "75% theory, 80% practicals",
                    "Exams": "Annual theory + practical exams",
                    "Thesis": "Mandatory dissertation",
                    "Passing Marks": "50% minimum",
                    "Registration": "State Medical Council/MCI"
                }
            },
            {
                "name": "MDS (Master of Dental Surgery)",
                "shortDesc": "Postgraduate program in dental specialties pursued after BDS.",
                "fullDesc": "MDS offers advanced training in dentistry fields like Orthodontics, Periodontology, Oral Surgery, Prosthodontics, etc. It includes clinical training, research, and specialization.",
                "eligibility": {
                    "Qualification": "BDS from a recognized dental college/university",
                    "Minimum Marks": "50% aggregate",
                    "Exam": "NEET-MDS",
                    "Internship": "1-year compulsory internship",
                    "Age Limit": "As per institution rules",
                    "Nationality": "Indian, NRIs, Foreign Nationals"
                },
                "duration": "3 years + internship (6 months – 1 year)",
                "collegeLink": "College.php",
                "courseStructure": {
                    "Year 1": "Dental Anatomy, Oral Medicine, Radiology, Biostatistics, Diagnostic Tools",
                    "Year 2": "Specialization Core: Periodontology, Oral Surgery, Orthodontics, Prosthodontics",
                    "Year 3": "Advanced Clinical Practice, Research Work, Dissertation"
                },
                "internship": "Final year clinical rotations in specialized dental fields",
                "criteria": {
                    "Attendance": "75% theory, 80% practical",
                    "Exams": "Annual exams",
                    "Thesis": "Mandatory research dissertation",
                    "Passing Marks": "50% minimum",
                    "Registration": "Dental Council of India"
                }
            },
            {
                "name": "MD/MS Ayurveda",
                "shortDesc": "Postgraduate program in Ayurvedic Medicine & Surgery after BAMS.",
                "fullDesc": "MD Ayurveda involves advanced studies in internal medicine, gynecology, pediatrics, and therapies, while MS Ayurveda focuses on surgical specialties like Shalya Tantra and Shalakya Tantra.",
                "eligibility": {
                    "Qualification": "BAMS from a recognized university",
                    "Minimum Marks": "50% aggregate",
                    "Exam": "AIAPGET or state-level exams",
                    "Internship": "1-year compulsory internship",
                    "Age Limit": "No upper age limit (varies by institution)",
                    "Nationality": "Indian, NRIs, Foreign Nationals"
                },
                "duration": "3 years (MD/MS) + Internship",
                "collegeLink": "College.php",
                "courseStructure": {
                    "Year 1": "Ayurvedic Anatomy, Physiology, Dravyaguna, Rasashastra, Pathology, Sanskrit literature",
                    "Year 2": "Specialization practice (MD: Kayachikitsa, Panchakarma, Stri Roga; MS: Shalya, Shalakya, etc.)",
                    "Year 3": "Advanced specialization, thesis, clinical training, surgeries"
                },
                "internship": "6 months – 1 year in Ayurvedic hospitals",
                "criteria": {
                    "Attendance": "75% theory, 80% practical",
                    "Exams": "Annual theory + practical exams",
                    "Thesis": "Mandatory dissertation",
                    "Passing Marks": "50% minimum",
                    "Registration": "Ayurveda Council / CCIM"
                }
            },
            {
                "name": "MD Homeopathy",
                "shortDesc": "Advanced specialization in Homeopathy after BHMS.",
                "fullDesc": "MD in Homeopathy provides advanced clinical training, research, and specialization in fields like Organon, Materia Medica, Repertory, Pediatrics, Psychiatry, etc.",
                "eligibility": {
                    "Qualification": "BHMS from a recognized university",
                    "Minimum Marks": "50% aggregate",
                    "Exam": "AIAPGET (Homeopathy)",
                    "Internship": "1-year compulsory internship",
                    "Age Limit": "No upper age limit",
                    "Nationality": "Indian, NRIs, Foreign Nationals"
                },
                "duration": "3 years",
                "collegeLink": "College.php",
                "courseStructure": {
                    "Year 1": "Specialization foundation, research basics, allied subjects, thesis start",
                    "Year 2": "Clinical exposure, case studies, advanced repertory & materia medica",
                    "Year 3": "Specialization mastery, dissertation, final exams"
                },
                "internship": "Hands-on clinical training in OPD/IPD during course",
                "criteria": {
                    "Attendance": "75% theory, 80% clinical",
                    "Exams": "Annual exams (theory + practical + viva)",
                    "Thesis": "Mandatory dissertation",
                    "Passing Marks": "50% minimum",
                    "Registration": "NCH / State Council"
                }
            },
            {
                "name": "MPT (Master of Physiotherapy)",
                "shortDesc": "2-year PG program specializing in physiotherapy fields.",
                "fullDesc": "MPT provides advanced clinical and academic skills in physiotherapy, focusing on rehabilitation, manual therapy, sports, pediatrics, geriatrics, and neuro physiotherapy.",
                "eligibility": {
                    "Qualification": "BPT from a recognized university",
                    "Minimum Marks": "50–55% aggregate",
                    "Exam": "Varies (IPU CET, CUCET, or merit)",
                    "Internship": "6-month compulsory internship after BPT",
                    "Age Limit": "No upper age limit",
                    "Nationality": "Indian & Foreign Nationals"
                },
                "duration": "2 years (4 semesters)",
                "collegeLink": "College.php",
                "courseStructure": {
                    "Semester 1": "Advanced Anatomy, Physiology, Biomechanics, Research, Clinical Observation",
                    "Semester 2": "Diagnosis, Electrotherapy, Rehabilitation Principles, Specialization Subject I",
                    "Semester 3": "Advanced Clinical Practice, Pharmacology, Dissertation Work",
                    "Semester 4": "Dissertation submission, Advanced Techniques, Clinical Management"
                },
                "internship": "Post-BPT internship required before admission",
                "criteria": {
                    "Attendance": "75% theory, 80% practical",
                    "Exams": "Semester exams",
                    "Dissertation": "Mandatory research project",
                    "Passing Marks": "50% minimum",
                    "Registration": "Physiotherapy Council / RCI"
                },
                "careerOptions": [
                    "Hospital/Clinic Physiotherapist",
                    "Rehabilitation Expert",
                    "Lecturer in Physiotherapy colleges",
                    "Private Practice",
                    "Researcher in Health Startups/NGOs"
                ]
            }
        ];

        // DOM elements
        const ugContainer = document.getElementById('ug-container');
        const pgContainer = document.getElementById('pg-container');
        const modal = document.getElementById('courseModal');
        const closeModalBtn = document.getElementById('closeModal');
        const modalCourseName = document.getElementById('modalCourseName');
        const modalCourseDesc = document.getElementById('modalCourseDesc');
        const modalEligibility = document.getElementById('modalEligibility');
        const additionalDetails = document.getElementById('additionalDetails');
        const collegePageLink = document.getElementById('collegePageLink');

        // Function to create course cards
        function createCourseCard(course, type) {
            const card = document.createElement('div');
            card.className = 'course-card';
            card.innerHTML = `
                <div class="card-content">
                    <h3 class="course-name">${course.name}</h3>
                    <p class="course-desc">${course.shortDesc}</p>
                    <button class="btn view-details" data-type="${type}">View Details</button>
                </div>
            `;
            return card;
        }

        // Function to display courses
        function displayCourses() {
            // Display UG courses
            ugData.forEach((course, index) => {
                const card = createCourseCard(course, 'ug');
                ugContainer.appendChild(card);

                // Add event listener to the button
                const viewDetailsBtn = card.querySelector('.view-details');
                viewDetailsBtn.addEventListener('click', () => {
                    openModal(course);
                });
            });

            // Display PG courses
            pgData.forEach((course, index) => {
                const card = createCourseCard(course, 'pg');
                pgContainer.appendChild(card);

                // Add event listener to the button
                const viewDetailsBtn = card.querySelector('.view-details');
                viewDetailsBtn.addEventListener('click', () => {
                    openModal(course);
                });
            });
        }

        // Function to open modal with course details
        function openModal(course) {
            modalCourseName.textContent = course.name;
            modalCourseDesc.textContent = course.fullDesc;

            // Clear previous eligibility criteria
            modalEligibility.innerHTML = '';

            // Add eligibility criteria
            for (const [key, value] of Object.entries(course.eligibility)) {
                const criteriaItem = document.createElement('div');
                criteriaItem.className = 'criteria-item';
                criteriaItem.innerHTML = `<strong>${key}</strong> ${value}`;
                modalEligibility.appendChild(criteriaItem);
            }

            // Clear previous additional details
            additionalDetails.innerHTML = '';

            // Add duration if available
            if (course.duration) {
                const durationDiv = document.createElement('div');
                durationDiv.innerHTML = `<h3>Duration</h3><p>${course.duration}</p>`;
                additionalDetails.appendChild(durationDiv);
            }

            // Set college link
            collegePageLink.href = course.collegeLink;

            // Display modal
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        // Function to close modal
        function closeModal() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Event listeners
        closeModalBtn.addEventListener('click', closeModal);
        window.addEventListener('click', (event) => {
            if (event.target === modal) {
                closeModal();
            }
        });

        // Initialize the page
        document.addEventListener('DOMContentLoaded', displayCourses);
    </script>

<script src="./assets/script.js"></script>

</body>

</html>