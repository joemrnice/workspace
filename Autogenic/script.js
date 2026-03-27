// script.js
// All JavaScript for Autogenic website — fully production ready

// Tailwind initialization
function initializeTailwind() {
    return {
        config(userConfig = {}) {
            return {
                content: [],
                theme: {
                    extend: {},
                },
                plugins: [],
                ...userConfig,
            }
        },
        theme: {
            extend: {},
        },
    }
}

let config = initializeTailwind().config()
document.documentElement.setAttribute('data-tailwind-config', JSON.stringify(config))

// Global vehicle data
const vehiclesDB = {
    1: {
        name: "Aether",
        type: "Sedan",
        category: "electric",
        price: "$89,000",
        range: "650 km",
        accel: "2.8s 0-60 mph",
        topSpeed: "240 km/h",
        power: "620 hp",
        image: "https://images.unsplash.com/photo-1492144534655-ae79c964c9d7",
        desc: "The flagship luxury sedan. Effortless performance, whisper-quiet cabin, and Level 4 autonomy as standard.",
        features: ["800V architecture", "NeuroDrive AI", "Panoramic glass roof", "Premium bio-leather interior"]
    },
    2: {
        name: "Summit",
        type: "SUV",
        category: "electric",
        price: "$118,000",
        range: "720 km",
        accel: "3.9s 0-60 mph",
        topSpeed: "220 km/h",
        power: "710 hp",
        image: "https://images.unsplash.com/photo-1550355291-bbee04a9204e",
        desc: "Family-sized luxury with uncompromising capability. The ultimate electric SUV for the modern pioneer.",
        features: ["7-seat configuration", "Air suspension", "Off-road mode", "360° camera system"]
    },
    3: {
        name: "Velocity",
        type: "Hypercar",
        category: "performance",
        price: "$450,000",
        range: "580 km",
        accel: "1.9s 0-60 mph",
        topSpeed: "380 km/h",
        power: "1,800 hp",
        image: "https://images.unsplash.com/photo-1583121274602-3e2820c69888",
        desc: "Pure performance incarnate. The fastest road-legal Autogenic ever built.",
        features: ["Carbon-ceramic brakes", "Active aerodynamics", "Track mode", "Hand-stitched Alcantara"]
    },
    4: {
        name: "Nexus",
        type: "Concept",
        category: "concept",
        price: "TBD 2027",
        range: "1,200 km",
        accel: "2.1s 0-60 mph",
        topSpeed: "320 km/h",
        power: "1,100 hp",
        image: "https://images.unsplash.com/photo-1503376780353-7e6692767b70",
        desc: "Vision of tomorrow. Flying-mode capable, fully autonomous, and built from next-generation metamaterials.",
        features: ["Morphing body panels", "Holographic HUD", "Swarm intelligence", "Zero-gravity seating"]
    },
    5: {
        name: "Lumina",
        type: "GT",
        category: "performance",
        price: "$165,000",
        range: "610 km",
        accel: "2.4s 0-60 mph",
        topSpeed: "310 km/h",
        power: "940 hp",
        image: "https://images.unsplash.com/photo-1560958089-b8a1929d6d8f",
        desc: "Grand touring redefined. The perfect balance of speed, comfort, and long-distance refinement.",
        features: ["Torque vectoring", "Adaptive cruise AI", "Bespoke audio system", "Heated/cooled massage seats"]
    },
    6: {
        name: "Horizon",
        type: "SUV",
        category: "electric",
        price: "$132,000",
        range: "680 km",
        accel: "4.1s 0-60 mph",
        topSpeed: "230 km/h",
        power: "680 hp",
        image: "https://images.unsplash.com/photo-1618843479313-40f8e9d4d5d5",
        desc: "Adventure without compromise. Built for both city streets and untouched wilderness.",
        features: ["All-terrain air suspension", "360° underbody cameras", "Integrated roof tent", "Overland mode"]
    }
}

// Smooth scroll helper
function smoothScrollTo(section) {
    const el = document.getElementById(section)
    if (el) {
        el.scrollIntoView({ behavior: 'smooth' })
    }
}

// Mobile menu
function toggleMobileMenu() {
    const menu = document.getElementById('mobile-menu')
    const btn = document.getElementById('hamburger-btn')
    const bar1 = document.getElementById('bar1')
    const bar2 = document.getElementById('bar2')
    const bar3 = document.getElementById('bar3')
    
    if (menu.classList.contains('hidden')) {
        menu.style.display = 'block'
        // Animate hamburger to X
        bar1.style.transform = 'rotate(45deg) translate(5px, 5px)'
        bar2.style.opacity = '0'
        bar3.style.transform = 'rotate(-45deg) translate(6px, -6px)'
    } else {
        menu.style.display = 'none'
        bar1.style.transform = ''
        bar2.style.opacity = '1'
        bar3.style.transform = ''
    }
    menu.classList.toggle('hidden')
}

// Filter vehicles
function filterVehicles(category) {
    // Update active state
    document.querySelectorAll('#filter-buttons button').forEach(btn => {
        if (btn.getAttribute('data-filter') === category) {
            btn.classList.add('active-filter', 'border-[#00E5FF]', 'bg-white/10')
        } else {
            btn.classList.remove('active-filter', 'border-[#00E5FF]', 'bg-white/10')
        }
    })
    
    const cards = document.querySelectorAll('.vehicle-card')
    cards.forEach(card => {
        if (category === 'all') {
            card.style.display = 'block'
        } else {
            card.style.display = card.getAttribute('data-category') === category ? 'block' : 'none'
        }
    })
}

// Open vehicle modal
function openVehicleModal(id) {
    const modal = document.getElementById('vehicle-modal')
    const contentContainer = document.getElementById('modal-content')
    const vehicle = vehiclesDB[id]
    
    if (!vehicle) return
    
    contentContainer.innerHTML = `
    <div class="grid lg:grid-cols-2 gap-10">
        <div>
            <img src="${vehicle.image}" alt="${vehicle.name}" class="rounded-3xl w-full shadow-2xl">
        </div>
        <div class="flex flex-col">
            <div class="flex justify-between items-start">
                <div>
                    <span class="px-4 py-1 text-xs rounded-3xl bg-[#00E5FF] text-[#0A2540]">${vehicle.type}</span>
                    <h1 class="text-6xl heading-font mt-3">${vehicle.name}</h1>
                </div>
                <div class="text-right">
                    <div class="text-5xl font-mono">${vehicle.price}</div>
                </div>
            </div>
            
            <div class="flex-1 mt-8 space-y-8">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div class="bg-white/10 rounded-2xl p-4">
                        <div class="text-[#00E5FF] font-mono text-3xl">${vehicle.range}</div>
                        <div class="text-xs uppercase">Range</div>
                    </div>
                    <div class="bg-white/10 rounded-2xl p-4">
                        <div class="text-[#00E5FF] font-mono text-3xl">${vehicle.accel}</div>
                        <div class="text-xs uppercase">Acceleration</div>
                    </div>
                    <div class="bg-white/10 rounded-2xl p-4">
                        <div class="text-[#00E5FF] font-mono text-3xl">${vehicle.power}</div>
                        <div class="text-xs uppercase">Power</div>
                    </div>
                </div>
                
                <p class="text-white/80 text-lg">${vehicle.desc}</p>
                
                <div>
                    <h4 class="uppercase text-sm mb-4">Signature features</h4>
                    <ul class="space-y-4">
                        ${vehicle.features.map(f => `<li class="flex items-center"><i class="fa-solid fa-circle-check mr-4 text-[#00E5FF]"></i> ${f}</li>`).join('')}
                    </ul>
                </div>
            </div>
            
            <div class="mt-auto pt-8 flex items-center gap-4">
                <button onclick="closeVehicleModal()" class="flex-1 py-6 border border-white/40 text-white rounded-3xl font-medium">CLOSE</button>
                <button onclick="closeVehicleModal();smoothScrollTo('contact')" class="flex-1 py-6 bg-[#00E5FF] text-[#0A2540] rounded-3xl font-semibold">CONFIGURE THIS MODEL</button>
            </div>
        </div>
    </div>`
    
    modal.classList.remove('hidden')
    modal.style.display = 'flex'
}

// Close vehicle modal
function closeVehicleModal() {
    const modal = document.getElementById('vehicle-modal')
    modal.style.display = 'none'
    modal.classList.add('hidden')
}

// Testimonial carousel
let currentSlide = 0
const totalSlides = 3

function showTestimonial(n) {
    const track = document.getElementById('testimonial-track')
    track.style.transform = `translateX(-${n * 100}%)`
    currentSlide = n
}

function nextTestimonial() {
    let next = currentSlide + 1
    if (next >= totalSlides) next = 0
    showTestimonial(next)
}

function prevTestimonial() {
    let prev = currentSlide - 1
    if (prev < 0) prev = totalSlides - 1
    showTestimonial(prev)
}

// Auto-play testimonials
function startTestimonialAutoPlay() {
    setInterval(() => {
        nextTestimonial()
    }, 5200)
}

// Counter animation
function animateValue(id, start, end, duration) {
    const obj = document.getElementById(id)
    if (!obj) return
    const range = end - start
    let startTimestamp = null
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp
        const progress = Math.min((timestamp - startTimestamp) / duration, 1)
        const value = Math.floor(progress * range + start)
        obj.innerHTML = value + (id === 'stat-km' ? '+' : '')
        if (progress < 1) {
            window.requestAnimationFrame(step)
        } else {
            obj.innerHTML = end + (id === 'stat-km' ? '+' : '')
        }
    }
    window.requestAnimationFrame(step)
}

// Intersection Observer for scroll animations + counters
function observeSections() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // Counters
                if (entry.target.id === 'about') {
                    animateValue('stat-models', 0, 50, 1400)
                    animateValue('stat-countries', 0, 12, 1400)
                    animateValue('stat-km', 0, 1200000, 1800)
                }
                
                // Add fade-in to sections
                entry.target.classList.add('fade-in')
                observer.unobserve(entry.target)
            }
        })
    }, { threshold: 0.3 })
    
    // Observe main sections
    const sections = document.querySelectorAll('section')
    sections.forEach(section => observer.observe(section))
    
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nav = document.getElementById('navbar')
        if (window.scrollY > 80) {
            nav.classList.add('navbar-scrolled')
        } else {
            nav.classList.remove('navbar-scrolled')
        }
    })
}

// Contact form client validation
function validateContactForm(e) {
    const name = document.getElementById('name').value.trim()
    const email = document.getElementById('email').value.trim()
    const subject = document.getElementById('subject').value.trim()
    const message = document.getElementById('message').value.trim()
    
    if (!name || !email || !subject || !message) {
        alert("Please fill in all required fields.")
        e.preventDefault()
        return false
    }
    
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert("Please enter a valid email address.")
        e.preventDefault()
        return false
    }
    
    // Allow form to submit to PHP
    return true
}

// Newsletter validation
function validateNewsletter(e) {
    const emailField = document.getElementById('newsletter-email')
    const email = emailField.value.trim()
    
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert("Please enter a valid email address.")
        e.preventDefault()
        return false
    }
    
    return true
}

// Fake film modal
function showFilmModal() {
    document.getElementById('film-modal').classList.remove('hidden')
    document.getElementById('film-modal').style.display = 'flex'
}

function hideFilmModal() {
    const modal = document.getElementById('film-modal')
    modal.style.display = 'none'
    modal.classList.add('hidden')
}

// Initialize everything
function launchWebsite() {
    initializeTailwind()
    observeSections()
    startTestimonialAutoPlay()
    
    console.log('%c🚀 Autogenic website ready. Premium luxury experience loaded.', 'color:#00E5FF; font-family:monospace; font-size:11px')
}

// Boot the site
window.onload = launchWebsite