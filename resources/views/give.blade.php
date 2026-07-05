@extends('layouts.app')

@section('title', 'Give - BCMAC Church')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/give.css') }}">
@endpush
@section('content')

<!-- Hero Section -->
<section class="give-hero">
    <div class="give-hero-overlay"></div>
    <div class="give-hero-content">
        <div class="give-hero-icon">
            <i class="fas fa-hand-holding-heart"></i>
        </div>
        <h1>Give</h1>
        <p>Your generosity transforms lives and advances God's kingdom</p>
    </div>
    <div class="give-hero-decoration">
        <div class="give-circle give-circle-1"></div>
        <div class="give-circle give-circle-2"></div>
    </div>
</section>

<!-- Scripture Section -->
<section class="give-scripture">
    <div class="container">
        <div class="scripture-card">
            <div class="scripture-icon">
                <i class="fas fa-quote-left"></i>
            </div>
            <p class="scripture-text">
                Each of you should give what you have decided in your heart to give, not reluctantly or under compulsion, 
                for God loves a cheerful giver.
            </p>
            <p class="scripture-reference">
                <span class="scripture-dash">—</span>
                2 Corinthians 9:7
            </p>
            <div class="scripture-icon-right">
                <i class="fas fa-quote-right"></i>
            </div>
        </div>
    </div>
</section>

<!-- Why Give Section -->
<section class="why-give-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label">OUR IMPACT</span>
            <h2 class="section-title">Why Your Giving Matters</h2>
            <p class="section-description">
                Your gifts help us fulfill our mission to spread the Gospel and serve our community
            </p>
        </div>
        
        <div class="impact-grid">
            <div class="impact-card">
                <div class="impact-icon">
                    <i class="fas fa-church"></i>
                </div>
                <h3>Ministry Support</h3>
                <p>Funding worship services, programs, and church operations</p>
            </div>
            <div class="impact-card">
                <div class="impact-icon">
                    <i class="fas fa-hands-helping"></i>
                </div>
                <h3>Community Outreach</h3>
                <p>Serving those in need through compassion and action</p>
            </div>
            <div class="impact-card">
                <div class="impact-icon">
                    <i class="fas fa-globe-asia"></i>
                </div>
                <h3>Missions</h3>
                <p>Supporting local and global mission efforts</p>
            </div>
            <div class="impact-card">
                <div class="impact-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3>Discipleship</h3>
                <p>Equipping believers to grow in their faith journey</p>
            </div>
        </div>
    </div>
</section>

<!-- Giving Options Section -->
<section class="giving-options-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label">WAYS TO GIVE</span>
            <h2 class="section-title">Choose Your Giving Method</h2>
            <p class="section-description">
                We've made it easy for you to give securely and conveniently
            </p>
        </div>
        
        @if($givings->count() > 0)
        <div class="giving-grid">
            @foreach($givings as $giving)
            <div class="giving-card">
                <div class="giving-card-header">
                    <div class="giving-icon-wrapper">
                        <i class="fas fa-{{ $giving->type == 'gcash' ? 'mobile-alt' : ($giving->type == 'paymaya' ? 'credit-card' : 'university') }}"></i>
                    </div>
                    <div class="giving-badge">
                        @if($giving->type == 'gcash')
                            <i class="fas fa-qrcode"></i> QR Available
                        @elseif($giving->type == 'paymaya')
                            Online Payment
                        @else
                            Bank Transfer
                        @endif
                    </div>
                </div>
                
                <div class="giving-card-body">
                    <h3 class="giving-title">{{ $giving->title }}</h3>
                    
                    @if($giving->account_name)
                    <div class="giving-info">
                        <i class="fas fa-user"></i>
                        <div>
                            <span class="info-label">Account Name</span>
                            <span class="info-value">{{ $giving->account_name }}</span>
                        </div>
                    </div>
                    @endif
                    
                    @if($giving->account_number)
                    <div class="giving-info">
                        <i class="fas fa-hashtag"></i>
                        <div>
                            <span class="info-label">Account Number</span>
                            <span class="info-value">{{ $giving->account_number }}</span>
                        </div>
                    </div>
                    @endif
                    
                    @if($giving->instructions)
                    <div class="giving-instructions">
                        <i class="fas fa-info-circle"></i>
                        <p>{{ $giving->instructions }}</p>
                    </div>
                    @endif

                    {{-- QR Code for GCash --}}
                    @if($giving->type == 'gcash')
                    <div class="qr-section">
                        <div class="qr-header">
                            <i class="fas fa-qrcode"></i>
                            <span>Scan to Pay</span>
                        </div>
                        <div class="qr-container">
                            <img src="{{ asset('images/gcash.jpg') }}" alt="GCash QR Code">
                            <div class="qr-overlay">
                                <i class="fas fa-expand-alt"></i>
                            </div>
                        </div>
                        <p class="qr-hint">
                            <i class="fas fa-mobile-alt"></i>
                            Open your GCash app and scan
                        </p>
                    </div>
                    @endif
                </div>
                
                <div class="giving-card-footer">
                    <button class="btn-copy" onclick="copyAccountNumber('{{ $giving->account_number }}')">
                        <i class="fas fa-copy"></i>
                        Copy Account Number
                    </button>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="empty-giving-state">
            <i class="fas fa-heart"></i>
            <p>Giving information will be updated soon.</p>
            <span>Please check back later or contact us for more details</span>
        </div>
        @endif
    </div>
</section>

<!-- Ways to Give Info -->
<section class="giving-ways-section">
    <div class="container">
        <div class="giving-ways-card">
            <div class="ways-left">
                <h3>Other Ways to Give</h3>
                <ul class="ways-list">
                    <li>
                        <i class="fas fa-church"></i>
                        <span>During worship services</span>
                    </li>
                    <li>
                        <i class="fas fa-envelope"></i>
                        <span>Mail your offering to the church</span>
                    </li>
                    <li>
                        <i class="fas fa-calendar-check"></i>
                        <span>Set up recurring donations</span>
                    </li>
                    <li>
                        <i class="fas fa-gift"></i>
                        <span>Special offerings for missions</span>
                    </li>
                </ul>
            </div>
            <div class="ways-right">
                <div class="ways-icon-large">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="section-header-center">
            <span class="section-label">HAVE QUESTIONS?</span>
            <h2 class="section-title">Frequently Asked Questions</h2>
        </div>
        
        <div class="faq-grid">
            <div class="faq-item">
                <div class="faq-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h4>Is my giving secure?</h4>
                <p>Yes! We use secure payment methods and your information is always protected.</p>
            </div>
            <div class="faq-item">
                <div class="faq-icon">
                    <i class="fas fa-file-invoice"></i>
                </div>
                <h4>Can I get a receipt?</h4>
                <p>Absolutely. Contact us with your transaction details and we'll provide documentation.</p>
            </div>
            <div class="faq-item">
                <div class="faq-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h4>How is my gift used?</h4>
                <p>Your donations support ministries, missions, community outreach, and church operations.</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact CTA -->
<section class="give-cta-section">
    <div class="container">
        <div class="give-cta-content">
            <h2>Need Help or Have Questions?</h2>
            <p>Our team is here to assist you with your giving or answer any questions you may have.</p>
            <a href="{{ route('contact') }}" class="btn-cta">
                <i class="fas fa-envelope"></i>
                Contact Us
            </a>
        </div>
    </div>
</section>

<script>
// Copy Account Number Function
function copyAccountNumber(accountNumber) {
    // Create temporary input element
    const tempInput = document.createElement('input');
    tempInput.value = accountNumber;
    document.body.appendChild(tempInput);
    
    // Select and copy
    tempInput.select();
    tempInput.setSelectionRange(0, 99999); // For mobile devices
    
    try {
        document.execCommand('copy');
        
        // Find the clicked button
        const button = event.target.closest('.btn-copy');
        const originalText = button.innerHTML;
        
        // Show success feedback
        button.innerHTML = '<i class="fas fa-check"></i> Copied!';
        button.classList.add('copied');
        
        // Reset after 2 seconds
        setTimeout(() => {
            button.innerHTML = originalText;
            button.classList.remove('copied');
        }, 2000);
        
    } catch (err) {
        console.error('Failed to copy:', err);
        alert('Failed to copy. Please copy manually: ' + accountNumber);
    }
    
    // Remove temporary input
    document.body.removeChild(tempInput);
}

// QR Code Modal (Optional Enhancement)
document.addEventListener('DOMContentLoaded', function() {
    const qrContainers = document.querySelectorAll('.qr-container');
    
    qrContainers.forEach(container => {
        container.addEventListener('click', function() {
            const img = this.querySelector('img');
            const modal = createQRModal(img.src);
            document.body.appendChild(modal);
            
            setTimeout(() => {
                modal.classList.add('active');
            }, 10);
        });
    });
});

function createQRModal(imageSrc) {
    const modal = document.createElement('div');
    modal.className = 'qr-modal';
    modal.innerHTML = `
        <div class="qr-modal-overlay"></div>
        <div class="qr-modal-content">
            <button class="qr-modal-close">&times;</button>
            <img src="${imageSrc}" alt="QR Code">
            <p>Scan this QR code with your GCash app</p>
        </div>
    `;
    
    // Close modal on click
    modal.querySelector('.qr-modal-overlay').addEventListener('click', () => {
        modal.classList.remove('active');
        setTimeout(() => modal.remove(), 300);
    });
    
    modal.querySelector('.qr-modal-close').addEventListener('click', () => {
        modal.classList.remove('active');
        setTimeout(() => modal.remove(), 300);
    });
    
    return modal;
}
</script>

@endsection