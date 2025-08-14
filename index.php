<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Data Record Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .form-container {
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 800px;
            width: 100%;
            animation: slideIn 0.6s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .form-header h1 {
            font-size: 2rem;
            font-weight: 300;
            margin-bottom: 10px;
        }

        .form-header p {
            opacity: 0.9;
            font-weight: 300;
        }

        .form-content {
            padding: 40px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .form-group {
            position: relative;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: 500;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, select, textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #fdfdfd;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #3498db;
            background: white;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.15);
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        .error {
            color: #e74c3c;
            font-size: 12px;
            margin-top: 5px;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .error.show {
            opacity: 1;
        }

        .input-error {
            border-color: #e74c3c !important;
            background: #fdf2f2;
        }

        .submit-btn {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            padding: 18px 40px;
            border: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(44, 62, 80, 0.3);
            background: linear-gradient(135deg, #34495e 0%, #2c3e50 100%);
        }

        .submit-btn:active {
            transform: translateY(0);
        }

        .success-message {
            background: #d5edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 4px solid #28a745;
            display: none;
        }

        .data-preview {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 20px;
            margin-top: 20px;
            display: none;
        }

        .data-preview h3 {
            color: #2c3e50;
            margin-bottom: 15px;
            border-bottom: 2px solid #ecf0f1;
            padding-bottom: 10px;
        }

        .data-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #ecf0f1;
        }

        .data-item:last-child {
            border-bottom: none;
        }

        .data-label {
            font-weight: 600;
            color: #495057;
        }

        .data-value {
            color: #6c757d;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .form-content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <div class="form-header">
            <h1>Employee Record System</h1>
            <p>Complete employee data collection with validation</p>
        </div>
        
        <div class="form-content">
            <div class="success-message" id="successMessage">
                Employee record has been successfully validated and saved!
            </div>

            <form id="employeeForm">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="firstName">First Name *</label>
                        <input type="text" id="firstName" name="firstName" required>
                        <div class="error" id="firstNameError"></div>
                    </div>

                    <div class="form-group">
                        <label for="lastName">Last Name *</label>
                        <input type="text" id="lastName" name="lastName" required>
                        <div class="error" id="lastNameError"></div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                        <div class="error" id="emailError"></div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required>
                        <div class="error" id="phoneError"></div>
                    </div>

                    <div class="form-group">
                        <label for="employeeId">Employee ID *</label>
                        <input type="text" id="employeeId" name="employeeId" required>
                        <div class="error" id="employeeIdError"></div>
                    </div>

                    <div class="form-group">
                        <label for="department">Department *</label>
                        <select id="department" name="department" required>
                            <option value="">Select Department</option>
                            <option value="HR">Human Resources</option>
                            <option value="IT">Information Technology</option>
                            <option value="Finance">Finance</option>
                            <option value="Marketing">Marketing</option>
                            <option value="Operations">Operations</option>
                            <option value="Sales">Sales</option>
                        </select>
                        <div class="error" id="departmentError"></div>
                    </div>

                    <div class="form-group">
                        <label for="position">Job Position *</label>
                        <input type="text" id="position" name="position" required>
                        <div class="error" id="positionError"></div>
                    </div>

                    <div class="form-group">
                        <label for="salary">Annual Salary ($) *</label>
                        <input type="number" id="salary" name="salary" min="0" step="1000" required>
                        <div class="error" id="salaryError"></div>
                    </div>

                    <div class="form-group">
                        <label for="hireDate">Hire Date *</label>
                        <input type="date" id="hireDate" name="hireDate" required>
                        <div class="error" id="hireDateError"></div>
                    </div>

                    <div class="form-group">
                        <label for="birthDate">Date of Birth *</label>
                        <input type="date" id="birthDate" name="birthDate" required>
                        <div class="error" id="birthDateError"></div>
                    </div>

                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                            <option value="Prefer not to say">Prefer not to say</option>
                        </select>
                        <div class="error" id="genderError"></div>
                    </div>

                    <div class="form-group">
                        <label for="emergencyContact">Emergency Contact *</label>
                        <input type="tel" id="emergencyContact" name="emergencyContact" required>
                        <div class="error" id="emergencyContactError"></div>
                    </div>

                    <div class="form-group full-width">
                        <label for="address">Full Address *</label>
                        <textarea id="address" name="address" required placeholder="Enter complete address including street, city, state, and zip code"></textarea>
                        <div class="error" id="addressError"></div>
                    </div>

                    <div class="form-group full-width">
                        <label for="notes">Additional Notes</label>
                        <textarea id="notes" name="notes" placeholder="Any additional information or special notes"></textarea>
                        <div class="error" id="notesError"></div>
                    </div>
                </div>

                <button type="submit" class="submit-btn">Save Employee Record</button>
            </form>

            <div class="data-preview" id="dataPreview">
                <h3>Submitted Data Preview</h3>
                <div id="previewContent"></div>
            </div>
        </div>
    </div>

    <script>
        class EmployeeFormValidator {
            constructor() {
                this.form = document.getElementById('employeeForm');
                this.successMessage = document.getElementById('successMessage');
                this.dataPreview = document.getElementById('dataPreview');
                this.previewContent = document.getElementById('previewContent');
                
                this.initializeEventListeners();
            }

            initializeEventListeners() {
                this.form.addEventListener('submit', (e) => this.handleSubmit(e));
                
                // Real-time validation
                const inputs = this.form.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    input.addEventListener('blur', () => this.validateField(input));
                    input.addEventListener('input', () => this.clearFieldError(input));
                });
            }

            sanitizeInput(input) {
                return input.trim()
                    .replace(/[<>]/g, '') // Remove potential HTML tags
                    .replace(/[\u0000-\u001f\u007f-\u009f]/g, ''); // Remove control characters
            }

            validateEmail(email) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return emailRegex.test(email);
            }

            validatePhone(phone) {
                const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
                const cleanPhone = phone.replace(/[\s\-\(\)\.]/g, '');
                return phoneRegex.test(cleanPhone) && cleanPhone.length >= 10;
            }

            validateEmployeeId(id) {
                const idRegex = /^[A-Z0-9]{3,10}$/;
                return idRegex.test(id.toUpperCase());
            }

            validateAge(birthDate) {
                const today = new Date();
                const birth = new Date(birthDate);
                const age = today.getFullYear() - birth.getFullYear();
                const monthDiff = today.getMonth() - birth.getMonth();
                
                if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
                    age--;
                }
                
                return age >= 16 && age <= 80;
            }

            validateHireDate(hireDate) {
                const today = new Date();
                const hire = new Date(hireDate);
                const oneYearAgo = new Date(today.getFullYear() - 1, today.getMonth(), today.getDate());
                const tenYearsFromNow = new Date(today.getFullYear() + 10, today.getMonth(), today.getDate());
                
                return hire >= oneYearAgo && hire <= tenYearsFromNow;
            }

            validateField(field) {
                const fieldName = field.name;
                const value = this.sanitizeInput(field.value);
                const errorElement = document.getElementById(fieldName + 'Error');
                let isValid = true;
                let errorMessage = '';

                // Clear previous error
                this.clearFieldError(field);

                // Required field validation
                if (field.required && !value) {
                    errorMessage = 'This field is required';
                    isValid = false;
                }

                // Specific field validations
                if (value && isValid) {
                    switch (fieldName) {
                        case 'firstName':
                        case 'lastName':
                            if (value.length < 2 || value.length > 50) {
                                errorMessage = 'Name must be between 2 and 50 characters';
                                isValid = false;
                            } else if (!/^[a-zA-Z\s\-']+$/.test(value)) {
                                errorMessage = 'Name can only contain letters, spaces, hyphens, and apostrophes';
                                isValid = false;
                            }
                            break;

                        case 'email':
                            if (!this.validateEmail(value)) {
                                errorMessage = 'Please enter a valid email address';
                                isValid = false;
                            }
                            break;

                        case 'phone':
                        case 'emergencyContact':
                            if (!this.validatePhone(value)) {
                                errorMessage = 'Please enter a valid phone number (10+ digits)';
                                isValid = false;
                            }
                            break;

                        case 'employeeId':
                            if (!this.validateEmployeeId(value)) {
                                errorMessage = 'Employee ID must be 3-10 characters (letters and numbers only)';
                                isValid = false;
                            }
                            break;

                        case 'position':
                            if (value.length < 2 || value.length > 100) {
                                errorMessage = 'Position must be between 2 and 100 characters';
                                isValid = false;
                            }
                            break;

                        case 'salary':
                            const salary = parseFloat(value);
                            if (isNaN(salary) || salary < 15000 || salary > 1000000) {
                                errorMessage = 'Salary must be between $15,000 and $1,000,000';
                                isValid = false;
                            }
                            break;

                        case 'birthDate':
                            if (!this.validateAge(value)) {
                                errorMessage = 'Age must be between 16 and 80 years';
                                isValid = false;
                            }
                            break;

                        case 'hireDate':
                            if (!this.validateHireDate(value)) {
                                errorMessage = 'Hire date must be within the last year or future (up to 10 years)';
                                isValid = false;
                            }
                            break;

                        case 'address':
                            if (value.length < 10 || value.length > 200) {
                                errorMessage = 'Address must be between 10 and 200 characters';
                                isValid = false;
                            }
                            break;

                        case 'notes':
                            if (value.length > 500) {
                                errorMessage = 'Notes cannot exceed 500 characters';
                                isValid = false;
                            }
                            break;
                    }
                }

                if (!isValid) {
                    this.showFieldError(field, errorMessage);
                }

                return isValid;
            }

            showFieldError(field, message) {
                field.classList.add('input-error');
                const errorElement = document.getElementById(field.name + 'Error');
                if (errorElement) {
                    errorElement.textContent = message;
                    errorElement.classList.add('show');
                }
            }

            clearFieldError(field) {
                field.classList.remove('input-error');
                const errorElement = document.getElementById(field.name + 'Error');
                if (errorElement) {
                    errorElement.textContent = '';
                    errorElement.classList.remove('show');
                }
            }

            handleSubmit(e) {
                e.preventDefault();
                
                let isFormValid = true;
                const formData = new FormData(this.form);
                const sanitizedData = {};

                // Validate all fields
                const fields = this.form.querySelectorAll('input, select, textarea');
                fields.forEach(field => {
                    if (!this.validateField(field)) {
                        isFormValid = false;
                    }
                    
                    // Sanitize and store data
                    if (field.type === 'number') {
                        sanitizedData[field.name] = parseFloat(formData.get(field.name)) || 0;
                    } else {
                        sanitizedData[field.name] = this.sanitizeInput(formData.get(field.name) || '');
                    }
                });

                if (isFormValid) {
                    this.showSuccess(sanitizedData);
                } else {
                    // Scroll to first error
                    const firstError = this.form.querySelector('.input-error');
                    if (firstError) {
                        firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstError.focus();
                    }
                }
            }

            showSuccess(data) {
                // Show success message
                this.successMessage.style.display = 'block';
                
                // Show data preview
                this.displayDataPreview(data);
                
                // Scroll to success message
                this.successMessage.scrollIntoView({ behavior: 'smooth', block: 'start' });
                
                // Optional: Reset form after delay
                setTimeout(() => {
                    if (confirm('Would you like to add another employee record?')) {
                        this.resetForm();
                    }
                }, 3000);
            }

            displayDataPreview(data) {
                const fieldLabels = {
                    firstName: 'First Name',
                    lastName: 'Last Name',
                    email: 'Email',
                    phone: 'Phone',
                    employeeId: 'Employee ID',
                    department: 'Department',
                    position: 'Position',
                    salary: 'Annual Salary',
                    hireDate: 'Hire Date',
                    birthDate: 'Birth Date',
                    gender: 'Gender',
                    emergencyContact: 'Emergency Contact',
                    address: 'Address',
                    notes: 'Notes'
                };

                let previewHTML = '';
                Object.entries(data).forEach(([key, value]) => {
                    if (value) {
                        let displayValue = value;
                        if (key === 'salary') {
                            displayValue = '$' + parseFloat(value).toLocaleString();
                        }
                        
                        previewHTML += `
                            <div class="data-item">
                                <span class="data-label">${fieldLabels[key]}:</span>
                                <span class="data-value">${displayValue}</span>
                            </div>
                        `;
                    }
                });

                this.previewContent.innerHTML = previewHTML;
                this.dataPreview.style.display = 'block';
            }

            resetForm() {
                this.form.reset();
                this.successMessage.style.display = 'none';
                this.dataPreview.style.display = 'none';
                
                // Clear all errors
                const fields = this.form.querySelectorAll('input, select, textarea');
                fields.forEach(field => this.clearFieldError(field));
            }
        }

        // Initialize the form validator when DOM is loaded
        document.addEventListener('DOMContentLoaded', () => {
            new EmployeeFormValidator();
        });
    </script>
</body>
</html>