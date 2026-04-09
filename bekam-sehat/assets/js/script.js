// API Base URL
const API_URL = '/bekam-sehat/backend/api/';

// Toast notification
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = `toast-message ${type}`;
    toast.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${message}`;
    document.body.appendChild(toast);
    setTimeout(() => toast.remove(), 3000);
}

// Load profile data from database
async function loadProfile() {
    try {
        const response = await fetch(API_URL + 'get_profile.php');
        const result = await response.json();
        
        if (result.success) {
            const profile = result.data.profile;
            const certificates = result.data.certificates;
            
            // Set profile data
            document.getElementById('profileName').innerText = profile.name;
            document.getElementById('profileTitle').innerText = profile.title + ' • ' + profile.experience;
            document.getElementById('profileCertification').innerText = profile.certification;
            document.getElementById('profileLocation').innerText = profile.practice_location;
            document.getElementById('profileClients').innerText = profile.total_clients;
            document.getElementById('profileHours').innerText = profile.practice_hours;
            document.getElementById('profileCommitment').innerText = profile.commitment;
            
            // Set avatar
            if (profile.avatar) {
                document.getElementById('profileAvatar').src = profile.avatar;
            } else {
                document.getElementById('profileAvatar').src = 'https://ui-avatars.com/api/?background=0f766e&color=fff&size=140&name=' + encodeURIComponent(profile.name);
            }
            
            // Load certificates
            const certGallery = document.getElementById('certGallery');
            if (certificates.length > 0) {
                certGallery.innerHTML = certificates.map(cert => `
                    <div class="cert-card">
                        <img class="cert-image" src="${cert.image_path}" alt="${cert.name}">
                        <div class="cert-info">
                            <span class="cert-name">${cert.name}</span>
                        </div>
                    </div>
                `).join('');
            } else {
                certGallery.innerHTML = '<div style="grid-column:1/-1; text-align:center; color:var(--gray); padding:40px;">Belum ada sertifikat.</div>';
            }
            
            // Hide loading, show content
            document.getElementById('profileLoading').style.display = 'none';
            document.getElementById('profileContent').style.display = 'block';
        } else {
            showToast(result.message, 'error');
        }
    } catch (error) {
        console.error('Error loading profile:', error);
        showToast('Gagal memuat data profile', 'error');
    }
}

// Load testimonials from database
async function loadTestimonials() {
    try {
        const response = await fetch(API_URL + 'get_testimonials.php');
        const result = await response.json();
        
        if (result.success) {
            const testimonials = result.data.testimonials;
            const avgRating = result.data.avg_rating;
            const totalReviews = result.data.total_reviews;
            
            // Update rating stats
            document.getElementById('avgRating').innerText = avgRating;
            document.getElementById('totalReviews').innerText = totalReviews;
            
            // Generate star rating display
            const fullStars = Math.floor(avgRating);
            const halfStar = avgRating % 1 >= 0.5;
            const emptyStars = 5 - fullStars - (halfStar ? 1 : 0);
            
            let starsHtml = '';
            for (let i = 0; i < fullStars; i++) starsHtml += '<i class="fas fa-star"></i>';
            if (halfStar) starsHtml += '<i class="fas fa-star-half-alt"></i>';
            for (let i = 0; i < emptyStars; i++) starsHtml += '<i class="far fa-star"></i>';
            document.getElementById('ratingStars').innerHTML = starsHtml;
            
            // Load testimonials
            const testimonialList = document.getElementById('testimonialList');
            if (testimonials.length > 0) {
                testimonialList.innerHTML = testimonials.map(t => `
                    <div class="testimonial-card">
                        <div class="testimonial-header">
                            <div class="testimonial-name">
                                <i class="fas fa-user-circle"></i> ${escapeHtml(t.customer_name)}
                            </div>
                            <div class="testimonial-rating">
                                ${renderStars(t.rating)}
                            </div>
                        </div>
                        <div class="testimonial-message">
                            "${escapeHtml(t.message)}"
                        </div>
                        <div class="testimonial-date">
                            <i class="far fa-calendar-alt"></i> ${t.date}
                        </div>
                    </div>
                `).join('');
            } else {
                testimonialList.innerHTML = '<div class="testimonial-card" style="text-align:center;">Belum ada ulasan. Jadilah yang pertama memberi ulasan!</div>';
            }
        }
    } catch (error) {
        console.error('Error loading testimonials:', error);
    }
}

// Helper function to render stars
function renderStars(rating) {
    let stars = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= rating) {
            stars += '<i class="fas fa-star" style="color: #f59e0b;"></i>';
        } else {
            stars += '<i class="far fa-star" style="color: #f59e0b;"></i>';
        }
    }
    return stars;
}

// Helper function to escape HTML
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Save booking to database
async function saveBooking(bookingData) {
    try {
        const response = await fetch(API_URL + 'save_booking.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(bookingData)
        });
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Error saving booking:', error);
        return { success: false, message: 'Gagal menyimpan booking' };
    }
}

// Save testimonial to database
async function saveTestimonial(testimonialData) {
    try {
        const response = await fetch(API_URL + 'save_testimonial.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(testimonialData)
        });
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Error saving testimonial:', error);
        return { success: false, message: 'Gagal menyimpan ulasan' };
    }
}

// Navigation
function setActivePage(pageId) {
    document.querySelectorAll('.page').forEach(page => page.classList.remove('active-page'));
    document.getElementById(pageId + 'Page').classList.add('active-page');
    document.querySelectorAll('.nav-item, .mobile-nav-item').forEach(btn => {
        btn.classList.remove('active');
        if (btn.getAttribute('data-page') === pageId) btn.classList.add('active');
    });
    
    // Refresh testimonials when home page is opened
    if (pageId === 'home') {
        loadTestimonials();
    }
}
window.navigateTo = setActivePage;

// Star rating selection for testimonial form
function initStarRating() {
    const stars = document.querySelectorAll('.rating-input .star');
    const ratingInput = document.getElementById('testimonialRating');
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.getAttribute('data-value');
            ratingInput.value = rating;
            
            // Update star display
            stars.forEach(s => {
                const val = parseInt(s.getAttribute('data-value'));
                if (val <= rating) {
                    s.innerHTML = '<i class="fas fa-star"></i>';
                } else {
                    s.innerHTML = '<i class="far fa-star"></i>';
                }
            });
        });
        
        // Hover effect
        star.addEventListener('mouseenter', function() {
            const rating = this.getAttribute('data-value');
            stars.forEach(s => {
                const val = parseInt(s.getAttribute('data-value'));
                if (val <= rating) {
                    s.innerHTML = '<i class="fas fa-star" style="color: #f59e0b;"></i>';
                } else {
                    s.innerHTML = '<i class="far fa-star" style="color: #f59e0b;"></i>';
                }
            });
        });
    });
    
    // Reset on mouse leave
    const ratingContainer = document.querySelector('.rating-input');
    if (ratingContainer) {
        ratingContainer.addEventListener('mouseleave', function() {
            const currentRating = parseInt(ratingInput.value) || 0;
            stars.forEach(s => {
                const val = parseInt(s.getAttribute('data-value'));
                if (val <= currentRating) {
                    s.innerHTML = '<i class="fas fa-star"></i>';
                } else {
                    s.innerHTML = '<i class="far fa-star"></i>';
                }
            });
        });
    }
}

// Event listeners after DOM loaded
document.addEventListener('DOMContentLoaded', function() {
    // Navigation
    document.querySelectorAll('.nav-item, .mobile-nav-item').forEach(btn => {
        btn.addEventListener('click', () => {
            const page = btn.getAttribute('data-page');
            if (page) setActivePage(page);
        });
    });
    
    // Booking form submit
    const bookingForm = document.getElementById('bookingFormModern');
    if (bookingForm) {
        bookingForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const bookingData = {
                customer_name: document.getElementById('customerName').value,
                customer_phone: document.getElementById('customerPhone').value,
                service: document.getElementById('service').value,
                booking_date: document.getElementById('bookingDate').value,
                booking_time: document.getElementById('bookingTime').value,
                complaint: document.getElementById('complaint').value
            };
            
            // Validation
            if (!bookingData.customer_name || !bookingData.customer_phone || !bookingData.booking_date) {
                showToast('Harap isi semua field yang wajib', 'error');
                return;
            }
            
            // Disable button
            const submitBtn = bookingForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Menyimpan...';
            submitBtn.disabled = true;
            
            const result = await saveBooking(bookingData);
            
            if (result.success) {
                showToast(result.message);
                bookingForm.reset();
            } else {
                showToast(result.message, 'error');
            }
            
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }
    
    // Testimonial form submit
    const testimonialForm = document.getElementById('testimonialForm');
    if (testimonialForm) {
        testimonialForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const testimonialData = {
                customer_name: document.getElementById('testimonialName').value,
                rating: parseInt(document.getElementById('testimonialRating').value),
                message: document.getElementById('testimonialMessage').value
            };
            
            // Validation
            if (!testimonialData.customer_name || !testimonialData.rating || !testimonialData.message) {
                showToast('Harap isi nama, rating, dan ulasan Anda', 'error');
                return;
            }
            
            // Disable button
            const submitBtn = testimonialForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-pulse"></i> Menyimpan...';
            submitBtn.disabled = true;
            
            const result = await saveTestimonial(testimonialData);
            
            if (result.success) {
                showToast(result.message);
                testimonialForm.reset();
                // Reset star rating display
                document.querySelectorAll('.rating-input .star').forEach(star => {
                    star.innerHTML = '<i class="far fa-star"></i>';
                });
                document.getElementById('testimonialRating').value = '';
            } else {
                showToast(result.message, 'error');
            }
            
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }
    
    // Set min date for booking (today)
    const today = new Date().toISOString().split('T')[0];
    const dateInput = document.getElementById('bookingDate');
    if (dateInput) {
        dateInput.min = today;
    }
    
    // Initialize star rating
    initStarRating();
    
    // Load profile and testimonials
    loadProfile();
    loadTestimonials();

    // Cek status booking berdasarkan nomor WhatsApp
async function checkBookingStatus(phone) {
    try {
        const response = await fetch(API_URL + 'check_booking.php?phone=' + encodeURIComponent(phone));
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('Error checking booking:', error);
        return { success: false, message: 'Gagal mengecek status' };
    }
}

// Update event listener untuk tombol cek status (tambahkan di DOMContentLoaded)
// Cari bagian DOMContentLoaded dan tambahkan:

document.getElementById('checkBookingBtn')?.addEventListener('click', async () => {
    const phone = document.getElementById('checkPhone').value;
    if (!phone) {
        showToast('Masukkan nomor WhatsApp Anda', 'error');
        return;
    }
    
    const resultDiv = document.getElementById('bookingStatusResult');
    resultDiv.style.display = 'block';
    resultDiv.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
    
    const result = await checkBookingStatus(phone);
    
    if (result.success && result.data.length > 0) {
        const bookings = result.data;
        let html = '<div style="background: var(--primary-soft); border-radius: 16px; padding: 20px;">';
        html += '<h4 style="margin-bottom: 16px;"><i class="fas fa-list"></i> Daftar Booking Anda</h4>';
        
        bookings.forEach(booking => {
            let statusClass = '';
            let statusText = '';
            switch(booking.status) {
                case 'pending': statusClass = 'status-pending'; statusText = 'Menunggu Konfirmasi'; break;
                case 'confirmed': statusClass = 'status-confirmed'; statusText = 'Dikonfirmasi ✅'; break;
                case 'completed': statusClass = 'status-completed'; statusText = 'Selesai ✅'; break;
                case 'cancelled': statusClass = 'status-cancelled'; statusText = 'Dibatalkan ❌'; break;
                default: statusClass = 'status-pending'; statusText = booking.status;
            }
            
            html += `
                <div style="background: white; border-radius: 12px; padding: 16px; margin-bottom: 12px; border-left: 4px solid var(--primary);">
                    <div style="display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 8px;">
                        <strong>📅 ${booking.booking_date}</strong>
                        <span class="status-badge ${statusClass}">${statusText}</span>
                    </div>
                    <div style="color: var(--gray); font-size: 14px;">
                        <div><i class="fas fa-clock"></i> ${booking.booking_time}</div>
                        <div><i class="fas fa-hand-holding-heart"></i> ${booking.service}</div>
                    </div>
                </div>
            `;
        });
        
        html += '</div>';
        resultDiv.innerHTML = html;
    } else {
        resultDiv.innerHTML = `
            <div style="background: #fee2e2; border-radius: 12px; padding: 16px; color: #ef4444;">
                <i class="fas fa-exclamation-circle"></i> ${result.message || 'Tidak ada booking ditemukan untuk nomor ini'}
            </div>
        `;
    }
});

});