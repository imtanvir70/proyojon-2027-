<!-- FOOTER (Desktop Only, hidden on mobile) -->
<footer class="app-footer desktop-footer mt-5 d-none d-lg-block">
    <div class="site-main-container py-4 py-lg-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="desktop-brand-badge"><i class="fa-solid fa-heart-pulse"></i></span>
                    <h4 class="fw-bold mb-0">Proyojon</h4>
                </div>
                <p class="text-sub small pe-lg-4 lang" data-en="Proyojon is an emergency response & life-saving community network in Bangladesh. Access nearest police stations, ambulances, fire brigades and voluntary blood donors instantly." data-bn="প্রয়োজন একটি জরুরী সেবা ও জীবন রক্ষাকারী কমিউনিটি প্ল্যাটফর্ম। নিকটস্থ পুলিশ, অ্যাম্বুলেন্স, ফায়ার সার্ভিস এবং রক্তদাতাদের তথ্য পান নিমিষেই।">
                    Proyojon is an emergency response & life-saving community network in Bangladesh. Access nearest police stations, ambulances, fire brigades and voluntary blood donors instantly.
                </p>
                <div class="d-flex gap-2 mt-3">
                    <a href="tel:999" class="badge bg-danger rounded-pill px-3 py-2 text-decoration-none"><i class="fa-solid fa-phone me-1"></i> 999 Hotline</a>
                    <a href="tel:333" class="badge bg-primary rounded-pill px-3 py-2 text-decoration-none"><i class="fa-solid fa-phone me-1"></i> 333 Info</a>
                </div>
            </div>

            <div class="col-lg-2 col-6">
                <h6 class="fw-bold mb-3 lang" data-en="Emergency Services" data-bn="জরুরী সেবাসমূহ">Emergency Services</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="{{ url('/services/police') }}" class="text-decoration-none footer-link lang" data-en="Police Stations" data-bn="পুলিশ স্টেশন">Police Stations</a></li>
                    <li><a href="{{ url('/services/ambulance') }}" class="text-decoration-none footer-link lang" data-en="Ambulance Services" data-bn="অ্যাম্বুলেন্স সার্ভিস">Ambulance Services</a></li>
                    <li><a href="{{ url('/services/fire_service') }}" class="text-decoration-none footer-link lang" data-en="Fire Brigades" data-bn="ফায়ার সার্ভিস">Fire Brigades</a></li>
                    <li><a href="{{ url('/services/hospital') }}" class="text-decoration-none footer-link lang" data-en="Hospitals" data-bn="হাসপাতাল">Hospitals</a></li>
                    <li><a href="{{ url('/services/pharmacy') }}" class="text-decoration-none footer-link lang" data-en="24/7 Pharmacies" data-bn="ফার্মেসি">24/7 Pharmacies</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-6">
                <h6 class="fw-bold mb-3 lang" data-en="Blood Bank" data-bn="ব্লাড ব্যাংক">Blood Bank</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small">
                    <li><a href="{{ url('/blood') }}" class="text-decoration-none footer-link lang" data-en="Blood Bank Home" data-bn="ব্লাড ব্যাংক হোম">Blood Bank Home</a></li>
                    <li><a href="{{ url('/blood/donors') }}" class="text-decoration-none footer-link lang" data-en="Find Ready Donors" data-bn="প্রস্তুত রক্তদাতা খুঁজুন">Find Ready Donors</a></li>
                    <li><a href="{{ url('/blood/requests') }}" class="text-decoration-none footer-link lang" data-en="Live Blood Requests" data-bn="লাইভ রক্তের আবেদন">Live Blood Requests</a></li>
                    <li><a href="{{ url('/blood/request/create') }}" class="text-decoration-none footer-link lang" data-en="Post Urgent Blood Request" data-bn="জরুরী রক্তের পোস্ট করুন">Post Urgent Blood Request</a></li>
                </ul>
            </div>

            <div class="col-lg-3">
                <h6 class="fw-bold mb-3 lang" data-en="Panic SOS" data-bn="প্যানিক এসওএস">Panic SOS</h6>
                <p class="small text-sub mb-3 lang" data-en="In a critical emergency, trigger instant SOS to notify nearby users within 2km radius." data-bn="মারাত্মক বিপদে অবিলম্বে এসওএস চেপে নিকটবর্তী ২ কিমি এলাকার ব্যবহারকারীদের জানান।">
                    In a critical emergency, trigger instant SOS to notify nearby users within 2km radius.
                </p>
                <button type="button" onclick="triggerSOS()" class="btn btn-outline-danger btn-sm rounded-pill px-3 py-2 fw-bold w-100">
                    <i class="fa-solid fa-triangle-exclamation me-1"></i> <span class="lang" data-en="Trigger SOS Alert" data-bn="এসওএস অ্যালার্ট শুরু করুন">Trigger SOS Alert</span>
                </button>
            </div>
        </div>

        <!-- Transparency & Legal Safety Disclaimer -->
        <div class="p-3 rounded-4 mt-4" style="background: rgba(0, 0, 0, 0.03); border: 1px solid rgba(0, 0, 0, 0.05); font-size: 0.82rem; line-height: 1.6;">
            <div class="d-flex align-items-start gap-2">
                <i class="fa-solid fa-shield-halved text-secondary mt-1 flex-shrink-0"></i>
                <div class="text-sub">
                    <span class="lang" data-en="Information Notice: Proyojon is an open citizen information directory. All helpline numbers, including 999 and 333, are in the public domain. This platform is not a government or law enforcement agency." data-bn="তথ্য নির্দেশিকা: প্রয়োজন (Proyojon) একটি উন্মুক্ত নাগরিক তথ্য সহায়িকা। ৯৯৯ ও ৩৩৩ সহ সকল হটলাইন নম্বর উন্মুক্ত পাবলিক ডোমেইনের অন্তর্ভুক্ত। এই প্ল্যাটফর্ম কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।">তথ্য নির্দেশিকা: প্রয়োজন (Proyojon) একটি উন্মুক্ত নাগরিক তথ্য সহায়িকা। ৯৯৯ ও ৩৩৩ সহ সকল হটলাইন নম্বর উন্মুক্ত পাবলিক ডোমেইনের অন্তর্ভুক্ত। এই প্ল্যাটফর্ম কোনো সরকারি বা আইনপ্রয়োগকারী সংস্থা নয়।</span>
                </div>
            </div>
        </div>

        <div class="border-top mt-4 pt-4 d-flex flex-wrap justify-content-between align-items-center small text-sub">
            <div>
                <span class="lang" data-en="© {{ date('Y') }} Proyojon. All Rights Reserved. Built for community safety in Bangladesh." data-bn="© {{ date('Y') }} প্রয়োজন। সর্বস্বত্ব সংরক্ষিত। বাংলাদেশের নাগরিকদের নিরাপত্তা সহায়তায় নিবেদিত।">© {{ date('Y') }} Proyojon. All Rights Reserved. Built for community safety in Bangladesh.</span>
            </div>
            <div class="d-flex gap-3 mt-2 mt-md-0">
                <span class="lang" data-en="Privacy Policy" data-bn="গোপনীয়তা নীতি">Privacy Policy</span>
                <span class="lang" data-en="Terms of Service" data-bn="শর্তাবলী">Terms of Service</span>
                <span class="lang" data-en="Safety Guidelines" data-bn="নিরাপত্তা নির্দেশিকা">Safety Guidelines</span>
            </div>
        </div>
    </div>
</footer>

