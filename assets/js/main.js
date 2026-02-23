/**
 * Elementary Grading System - Main JavaScript
 */

// Document Ready
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Sidebar toggle for mobile
    const sidebarToggle = document.getElementById('sidebarToggle');
    const mobileSidebarToggle = document.getElementById('mobileSidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('collapsed');
        });
    }

    if (mobileSidebarToggle) {
        mobileSidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
    }

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', function(e) {
        if (window.innerWidth < 992) {
            if (!sidebar.contains(e.target) && !mobileSidebarToggle.contains(e.target)) {
                sidebar.classList.remove('show');
            }
        }
    });

    // Auto-hide alerts
    setTimeout(function() {
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(function(alert) {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Confirm delete actions
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // Image preview on file input
    const imageInputs = document.querySelectorAll('.image-input');
    imageInputs.forEach(function(input) {
        input.addEventListener('change', function(e) {
            const preview = document.querySelector(this.dataset.preview);
            if (preview && this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // Grade input validation
    const gradeInputs = document.querySelectorAll('.grade-input');
    gradeInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            let value = parseFloat(this.value);
            if (value > 100) this.value = 100;
            if (value < 65) this.value = 65;
            
            // Update grade color
            updateGradeColor(this, value);
        });

        input.addEventListener('blur', function() {
            let value = parseFloat(this.value);
            if (isNaN(value) || value < 65) {
                this.value = '';
            }
        });
    });

    // Search functionality
    const searchInputs = document.querySelectorAll('.table-search');
    searchInputs.forEach(function(input) {
        input.addEventListener('input', function() {
            const tableId = this.dataset.table;
            const table = document.getElementById(tableId);
            if (table) {
                filterTable(table, this.value);
            }
        });
    });

    // Print functionality
    const printButtons = document.querySelectorAll('.btn-print');
    printButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            window.print();
        });
    });

    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Dynamic select options loading
    const dependentSelects = document.querySelectorAll('[data-depends-on]');
    dependentSelects.forEach(function(select) {
        const parentSelect = document.getElementById(select.dataset.dependsOn);
        if (parentSelect) {
            parentSelect.addEventListener('change', function() {
                loadDependentOptions(select, this.value);
            });
        }
    });

    // Calculate general average
    calculateGeneralAverages();
});

// Update grade input color based on value
function updateGradeColor(input, value) {
    input.classList.remove('grade-excellent', 'grade-good', 'grade-average', 'grade-poor');
    
    if (value >= 90) {
        input.classList.add('grade-excellent');
    } else if (value >= 85) {
        input.classList.add('grade-good');
    } else if (value >= 80) {
        input.classList.add('grade-average');
    } else {
        input.classList.add('grade-poor');
    }
}

// Filter table rows based on search term
function filterTable(table, searchTerm) {
    const rows = table.querySelectorAll('tbody tr');
    const term = searchTerm.toLowerCase();

    rows.forEach(function(row) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
    });
}

// Load dependent select options via AJAX
function loadDependentOptions(select, parentValue) {
    const url = select.dataset.url;
    const target = select.dataset.target;

    if (!parentValue) {
        select.innerHTML = '<option value="">Select...</option>';
        select.disabled = true;
        return;
    }

    select.disabled = true;
    select.innerHTML = '<option value="">Loading...</option>';

    fetch(url + '?id=' + parentValue)
        .then(response => response.json())
        .then(data => {
            select.innerHTML = '<option value="">Select...</option>';
            data.forEach(function(item) {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.name;
                select.appendChild(option);
            });
            select.disabled = false;
        })
        .catch(error => {
            console.error('Error loading options:', error);
            select.innerHTML = '<option value="">Error loading</option>';
        });
}

// Calculate general averages
function calculateGeneralAverages() {
    const averageCells = document.querySelectorAll('.general-average');
    averageCells.forEach(function(cell) {
        const row = cell.closest('tr');
        const grades = row.querySelectorAll('.quarter-grade');
        
        let sum = 0;
        let count = 0;
        
        grades.forEach(function(gradeCell) {
            const grade = parseFloat(gradeCell.textContent);
            if (!isNaN(grade)) {
                sum += grade;
                count++;
            }
        });
        
        if (count > 0) {
            const average = (sum / count).toFixed(2);
            cell.textContent = average;
            
            // Update status
            const statusCell = row.querySelector('.promotion-status');
            if (statusCell) {
                if (average >= 90) {
                    statusCell.innerHTML = '<span class="badge bg-success">With Honors</span>';
                } else if (average >= 75) {
                    statusCell.innerHTML = '<span class="badge bg-primary">Passed</span>';
                } else {
                    statusCell.innerHTML = '<span class="badge bg-danger">Failed</span>';
                }
            }
        }
    });
}

// Show loading spinner
function showLoading() {
    const overlay = document.createElement('div');
    overlay.className = 'spinner-overlay';
    overlay.innerHTML = '<div class="spinner"></div>';
    overlay.id = 'loadingOverlay';
    document.body.appendChild(overlay);
}

// Hide loading spinner
function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    if (overlay) {
        overlay.remove();
    }
}

// AJAX request helper
function ajaxRequest(url, method, data, callback) {
    showLoading();

    const options = {
        method: method,
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    };

    if (method === 'POST' && data) {
        if (data instanceof FormData) {
            options.body = data;
        } else {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(data);
        }
    }

    fetch(url, options)
        .then(response => response.json())
        .then(data => {
            hideLoading();
            if (callback) callback(data);
        })
        .catch(error => {
            hideLoading();
            console.error('AJAX Error:', error);
            alert('An error occurred. Please try again.');
        });
}

// Export table to CSV
function exportToCSV(tableId, filename) {
    const table = document.getElementById(tableId);
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(function(row) {
        const cols = row.querySelectorAll('td, th');
        const rowData = [];

        cols.forEach(function(col) {
            let data = col.textContent.replace(/"/g, '""').trim();
            rowData.push('"' + data + '"');
        });

        csv.push(rowData.join(','));
    });

    const csvContent = '\uFEFF' + csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');

    link.href = URL.createObjectURL(blob);
    link.download = filename + '.csv';
    link.click();
}

// Print specific element
function printElement(elementId) {
    const element = document.getElementById(elementId);
    if (!element) return;

    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html>
        <head>
            <title>Print</title>
            <link rel="stylesheet" href="${window.location.origin}/elementary-grading-system/assets/css/style.css">
            <style>
                body { padding: 20px; }
                @media print { body { padding: 0; } }
            </style>
        </head>
        <body>
            ${element.innerHTML}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.focus();
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 250);
}

// Confirm action with custom message
function confirmAction(message) {
    return confirm(message || 'Are you sure you want to proceed?');
}

// Format number with commas
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
}

// Validate email format
function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

// Validate phone number
function isValidPhone(phone) {
    const re = /^[\d\s\-\+\(\)]{10,20}$/;
    return re.test(phone);
}

// Debounce function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

// Throttle function
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

// Scroll to element smoothly
function scrollToElement(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
}

// Copy to clipboard
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}

// Format date
function formatDate(dateString, format) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'short', day: 'numeric' };
    return date.toLocaleDateString('en-US', options);
}

// Calculate age from birthdate
function calculateAge(birthdate) {
    const today = new Date();
    const birth = new Date(birthdate);
    let age = today.getFullYear() - birth.getFullYear();
    const monthDiff = today.getMonth() - birth.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
        age--;
    }
    
    return age;
}

// Dynamic modal content loading
function loadModalContent(modalId, url, data) {
    const modal = document.getElementById(modalId);
    const modalBody = modal.querySelector('.modal-body');
    
    modalBody.innerHTML = '<div class="text-center py-4"><div class="spinner"></div></div>';
    
    const formData = new FormData();
    for (const key in data) {
        formData.append(key, data[key]);
    }
    
    fetch(url, {
        method: 'POST',
        body: formData
    })
    .then(response => response.text())
    .then(html => {
        modalBody.innerHTML = html;
    })
    .catch(error => {
        modalBody.innerHTML = '<div class="alert alert-danger">Error loading content</div>';
    });
}
