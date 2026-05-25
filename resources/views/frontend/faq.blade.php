@extends('layouts.app')

@section('title', 'FAQ? - Zerago Cleaning Services')

@section('content')





    <main>
        <section class="relative bg-zink pt-28 pb-20 lg:pt-24 lg:pb-24 overflow-hidden border-b-4 border-zyellow">
            <div class="absolute inset-0 w-full h-full">
                <img src="https://images.pexels.com/photos/6195129/pexels-photo-6195129.jpeg?auto=compress&cs=tinysrgb&w=1920"
                    alt="FAQ Background" class="w-full h-full object-cover opacity-30" />
                <div class="absolute inset-0 bg-gradient-to-t from-zink to-zink/80"></div>
            </div>

            <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                <div
                    class="inline-block bg-white/10 text-white font-extrabold px-5 py-2 rounded-none uppercase tracking-widest text-[11px] mb-5 border border-white/20 backdrop-blur-sm shadow-sm">
                    Help & Support
                </div>
                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-black text-white tracking-tight leading-[1.1]">
                    Frequently Asked
                    <span class="text-zyellow">Questions</span>
                </h1>
                <p class="mt-6 text-white/80 text-base lg:text-sm max-w-2xl mx-auto leading-relaxed font-medium">
                    Find answers to the most common questions about our cleaning services, booking process, and policies.
                </p>
            </div>
        </section>

        <section class="py-20 lg:py-28 bg-zalt relative">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="space-y-4">

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">
                                Where do you provide cleaning services?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            We proudly serve Ipswich, London, and all counties in Essex, including Colchester,
                            Clacton-on-Sea, Harwich, Chelmsford, and beyond.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">Are
                                your cleaning products safe for children and pets?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            Yes! We use high-quality, eco-friendly, and non-toxic cleaning products that are completely safe
                            for both children and pets, while still ensuring a deep and hygienic clean.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">Do
                                I need to be home or on-site during the cleaning?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            Not at all. Many of our clients prefer to provide us with a spare key or access code. Our fully
                            vetted and trusted cleaners can complete the job while you are at work or away.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">How
                                do I book a cleaning service?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            Booking is easy! You can fill out our online estimation form, call our customer service lines
                            (01245 790 828 / 07231 418 06), or simply send us a message on WhatsApp to schedule your
                            cleaning.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">Can
                                I schedule a last-minute or same-day cleaning?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            Yes, we offer urgent and same-day emergency cleaning services subject to our team's
                            availability. Please call us directly for the fastest response on last-minute requests.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">Do
                                you offer cleaning services on weekends and holidays?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            Absolutely. We understand that your schedule might be busy, so we offer flexible weekend and
                            holiday cleaning slots. Advanced booking is recommended for these days.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">How
                                do I pay for my cleaning service?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            We accept a variety of convenient payment methods, including secure bank transfers, credit/debit
                            cards online, and cash payments upon the completion of the service.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">
                                What happens if I need to reschedule or cancel my booking?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            We ask that you provide us with at least 24 hours' notice if you need to cancel or reschedule
                            your appointment. This allows us to adjust our team's schedule without any late cancellation
                            fees.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">Are
                                your cleaners insured and background-checked?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            Yes. For your peace of mind and security, all Zerago cleaners are rigorously background-checked,
                            fully insured, and highly trained before they ever step foot in your property.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">Can
                                I request the same cleaner for every visit?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            We highly value consistency! If you book us for a regular weekly or bi-weekly cleaning schedule,
                            we will always aim to send the same trusted cleaner to your home or office.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">Do
                                you offer discounts for regular or long-term cleaning contracts?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            Yes, we love rewarding our loyal clients. We offer competitive, discounted rates and tailored
                            packages for ongoing residential and commercial cleaning contracts.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">Do
                                I need to provide cleaning supplies and equipment?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            No, you don't need to provide a thing. Our team arrives fully equipped with all the necessary
                            premium, eco-friendly cleaning supplies and professional tools.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">Do
                                you offer move-in cleaning services?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            Yes, we provide specialized Move-In and Move-Out cleaning services. We ensure every nook and
                            cranny is sanitized and sparkling before you move in or hand over the keys.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">
                                What is your refund policy?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            We are proud to offer a 48-Hour Satisfaction Policy. If you are not completely satisfied with
                            our service, notify us within 48 hours, and we will return to re-clean the specific area at no
                            extra cost.
                        </div>
                    </details>

                    <details
                        class="group bg-white border border-zborder rounded-none shadow-sm [&_summary::-webkit-details-marker]:hidden">
                        <summary class="flex items-center justify-between p-6 cursor-pointer list-none">
                            <h3 class="font-display font-bold text-zink text-lg group-open:text-zblue transition-colors">
                                How do I contact customer support?</h3>
                            <span
                                class="ml-4 flex-shrink-0 h-8 w-8 rounded-none bg-zalt border border-zborder grid place-items-center transition duration-300 group-open:-rotate-180 group-open:border-zblue group-open:text-zblue">
                                <i data-lucide="chevron-down" class="h-4 w-4"></i>
                            </span>
                        </summary>
                        <div
                            class="px-6 pb-6 text-zmute font-medium text-sm leading-relaxed border-t border-zborder/50 pt-4">
                            Our friendly support team is always here for you! You can call us at 01245 790 828 or 07231 418
                            06, message us directly on WhatsApp, or use the contact form on our website.
                        </div>
                    </details>

                </div>

                <div class="mt-16 bg-white border-2 border-zblue/20 rounded-none p-10 text-center shadow-md">
                    <div
                        class="h-16 w-16 bg-zblue/10 rounded-none grid place-items-center mx-auto mb-5 border border-zblue/20">
                        <i data-lucide="message-circle-question" class="h-8 w-8 text-zblue"></i>
                    </div>
                    <h3 class="font-display text-2xl font-black text-zink mb-3">Still have questions?</h3>
                    <p class="text-zmute font-medium mb-8 max-w-lg mx-auto">If you couldn't find the answer you were
                        looking for, feel free to reach out to our team directly. We are happy to help!</p>

                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="tel:01245790828"
                            class="inline-flex items-center justify-center gap-2 rounded-none bg-white hover:bg-zalt text-zink font-bold tracking-wide px-8 py-3 text-sm uppercase transition-colors border-2 border-zborder shadow-sm">
                            <i data-lucide="phone-call" class="h-4 w-4 text-zblue"></i> Call Us Now
                        </a>
                        <a href="#contact"
                            class="inline-flex items-center justify-center gap-2 rounded-none bg-zyellow hover:bg-zyellow-dark text-zink font-bold tracking-wide px-8 py-3 text-sm uppercase transition-colors border border-zyellow shadow-md">
                            Contact Support <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </div>

            </div>
        </section>
    </main>








@endsection
