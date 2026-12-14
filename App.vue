<script setup>
import QuoteForm from './QuoteForm.vue'
import {Play,Pause} from 'lucide-vue-next'
import {ref,onMounted,watch} from 'vue'
import {ArrowUpRight,ArrowDown,ArrowRight,ArrowLeft,ArrowUp,Menu,X,Plus,MapPin} from 'lucide-vue-next'
import blue from './blue.webp'
import fixing from './fixing.webp'
import flooring from './flooring.webp'
const quote=ref(null),film=ref(null),playing=ref(false)
const reduced=matchMedia('(prefers-reduced-motion: reduce)')
const motion=ref(!reduced.matches && !navigator.connection?.saveData)
function toggleFilm(){
 if(playing.value)film.value.pause()
 else {motion.value=true;film.value.src ||= '/frames-v1.mp4';film.value.play().catch(()=>{})}
}
const services=[
 {name:'Steel Wall Frames & Roof Trusses',lines:['Steel Wall Frames','& Roof Trusses'],tag:'Steel Trusses',image:blue,summary:'We install lightweight steel frames and roof trusses across Perth.',
 label:"Light gauge steel",
 title:"Wall and roof installation",
 intro:"We install light gauge steel framing for new builds and renovations across Perth, from individual homes to commercial projects.",
 process:"From plans to handover",
 description:"For complex layouts or staged renovations, we review the drawings with you before fabrication, agree on delivery dates and sequence the work around other trades. We keep you updated through installation and walk you through the finished frame.",
 cta:"Discuss your build",
 items:[
 ['Steel Wall Frames','We set out load-bearing walls and non-load-bearing partitions to suit the floor plan. We check frame dimensions, door and window openings, and alignment as we assemble each prefabricated section.'],
 ['Custom Roof Trusses','We work with your design team and engineers to coordinate fabrication for the roof shape and spans on your plans. Lightweight steel trusses arrive ready to lift into position, reducing on-site cutting and assembly.'],
 ['Bracing & Tie-Downs','We install the specified wall bracing, roof bracing and tie-downs. Before handover, we check the connections between the roof, wall frames and supporting structure against the engineering drawings.']]},
 {name:'Carpentry & Joinery',lines:['Carpentry','& Joinery'],tag:'Fixing Carpentry',image:fixing,summary:'We fit doors and trims, build custom stairs and install made-to-measure cabinetry.',
 label:"Carpentry & Joinery",
 title:"Doors, stairs and custom cabinetry",
 intro:"We fit the details that bring a room together, from the trim around a doorway to a staircase or a full wall of built-in storage.",
 process:"From site measure to final fit",
 description:"We check openings, floor heights and appliance dimensions before we start. Once the joinery is in place, we adjust hinges and runners, check clearances and walk through the finished rooms with you.",
 cta:"Discuss your joinery",
 items:[
 ['Fixing & Finishing Carpentry','We fit door and window frames, hang internal doors and install wall linings. We cut skirting boards and architraves to follow the room, matching profiles where trims meet.'],
 ['Custom Timber Staircases','We build and clad timber staircases to suit the stairwell and adjoining floors. We fit the treads, handrails and balustrades to match the selected timber and finish.'],
 ['Custom Cabinetry & Joinery','We fit kitchens, bathroom vanities, laundry cabinets and built-in storage. We align doors and drawer fronts and shape end panels to fit neatly against walls.']]},
 {name:'Tiles and Flooring',lines:['Tiles and','Flooring'],tag:'Floor Finishes',image:flooring,summary:'We prepare subfloors and install timber flooring, carpet and tiles.',
 label:"Tiles and Flooring",
 title:"Flooring and wall tiling",
 intro:"We prepare and finish floors across Perth homes and commercial spaces, from tiled wet areas to carpeted offices and open-plan living rooms.",
 process:"Where two finishes meet",
 description:"We plan the height of each surface before laying the first board or tile. That lets us position trims under doors, align adjoining rooms and keep transitions between carpet, tiles and timber smooth.",
 cta:"Discuss your flooring",
 items:[
 ['Structural Flooring Systems','We check the subfloor for uneven areas and level it before installation. We plan the board direction around entrances and sightlines, then lay solid hardwood, engineered timber or laminate.'],
 ['Premium Carpeting','We install acoustic carpet tiles in commercial spaces and broadloom carpet in homes and offices. We plan seams around foot traffic and finish the edges at doorways and stairs.'],
 ['Tile Installation','We lay porcelain, ceramic and natural stone tiles on walls and floors. We set out grout lines around windows, niches and fixtures to balance cuts across kitchens, bathrooms and laundries.']]}
]
function toggleService(i){
 expanded.value=expanded.value===i ? -1 : i
 if(expanded.value===i){
   requestAnimationFrame(()=>document.getElementById('scope-'+i).scrollIntoView({block:'start'}))
 }
}
function move(direction){slide.value=(slide.value+direction+services.length)%services.length}
function swipe(e){
 const dx=startX-e.changedTouches[0].clientX
 if(Math.abs(dx)>65)move(Math.sign(dx))
}
const links=['Home','Services','About','Contact']
const slide=ref(0),menu=ref(false),current=ref('Home'),scrolled=ref(false),expanded=ref(-1)
const address='32 Beenong St Wanneroo 6065 WA'
let startX=0
watch(slide,(i)=>{if(i)film.value.pause();else if(motion.value)film.value.play().catch(()=>{})})
onMounted(()=>{
 reduced.addEventListener('change',e=>{if(e.matches){motion.value=false;film.value.pause()}})
 const observer=new IntersectionObserver(entries=>entries.forEach(e=>{if(e.isIntersecting){e.target.classList.add('shown');observer.unobserve(e.target)}}),{threshold:.08})
 document.querySelectorAll('.reveal').forEach(el=>observer.observe(el))
 const update=()=>{
 scrolled.value=window.scrollY>45
 current.value=links.filter(l=>document.getElementById(l.toLowerCase()).getBoundingClientRect().top<innerHeight*.4).pop()||'Home'
 if(window.scrollY+innerHeight>=document.documentElement.scrollHeight-3)current.value='Contact'
 }
 update()
 window.addEventListener('scroll',update,{passive:true})
})
</script>
<template>
<header :class="{solid:scrolled||menu}" @keydown.esc="menu=false">
<div class="wrap flex h-full items-center justify-between">
<a class="logo flex items-center" href="#home" @click="menu=false">
<svg viewBox="0 0 74 40" width="63" aria-hidden="true"><path fill="currentColor" d="M0 2h10l10 22L30 2h10L23 38h-7zm27 36L44 2h9L36 38zM40 38L57 2l17 36H64l-7-15-7 15z"/></svg>WA FRAMING</a>
<nav :class="{opened:menu}"><a v-for="l in links" :key="l" :href="'#'+l.toLowerCase()" :class="{active:l===current}" @click="menu=false">{{l}}</a></nav>
<a class="btn small" href="#contact" @click="menu=false">Get in touch <ArrowUpRight :size="18"/></a>
<button class="md:hidden" aria-label="Toggle navigation" :aria-expanded="menu" @click="menu=!menu"><X v-if="menu"/><Menu v-else/></button>
</div>
</header>
<main @click="menu=false">
<section id="home" class="relative isolate overflow-hidden flex items-center" @touchstart.passive="startX=$event.touches[0].clientX" @touchend.passive="swipe">
<div class="scene absolute inset-0 -z-20">
<video ref="film" muted playsinline loop :autoplay="motion" :src="motion?'/frames-v1.mp4':undefined" :poster="blue" :class="{visible:slide===0}" @playing="playing=true" @pause="playing=false" class="absolute inset-0 size-full object-cover" aria-hidden="true"></video>
<img v-for="(s,i) in services.slice(1)" :key="s.name" :src="s.image" alt="" :class="{visible:i+1===slide}" class="absolute inset-0 size-full object-cover">
</div>
<div :key="slide" class="sweep" aria-hidden="true"></div>
<div class="shade absolute inset-0 -z-10"></div>
<div class="wrap hero">
<div class="eyebrow intro">Perth, Western Australia</div>
<h1 :key="slide" :class="{primary:slide===0}"><span v-for="(line,n) in services[slide].lines" :key="line"><b>{{line}}<i v-if="n===services[slide].lines.length-1">.</i><template v-else>&nbsp;</template></b></span></h1>
<p class="intro" :key="services[slide].name">{{services[slide].summary}}</p>
<a class="btn intro" href="#services">Explore services <ArrowDown :size="19"/></a>
</div>
<a href="#services" :key="slide" class="marker" @click="expanded=slide"><em></em><svg width="78" height="49"><path d="M0 0L48 48H78" fill="none" stroke="white"/></svg><strong>{{services[slide].tag}}</strong></a>
<div class="wrap controls absolute inset-x-0 flex items-center justify-between">
<a href="#services" class="scroll flex items-center gap-3"><span></span>Scroll to explore</a>
<div class="flex items-center gap-3"><button v-if="slide===0" class="pause" :aria-label="playing?'Pause video':'Play video'" @click="toggleFilm"><Pause v-if="playing" :size="17"/><Play v-else :size="17"/></button><div class="count flex items-center gap-4 mr-4" aria-live="polite"><span class="sr-only">{{services[slide].name}}</span>0{{slide+1}}<div class="track"><div :style="{transform:'translateX('+slide*100+'%)'}"></div></div><span class="opacity-60">03</span></div>
<button class="circle" aria-label="Previous image" @click="move(-1)"><ArrowLeft/></button><button class="circle" aria-label="Next image" @click="move(1)"><ArrowRight/></button></div>
</div>
</section>
<section id="services" class="light blockpad">
<div class="wrap reveal"><div class="eyebrow">Our services</div><h2>What we do<i>.</i></h2>
<div class="grid md:grid-cols-3 gap-10 md:gap-7 items-start">
<template v-for="(s,i) in services" :key="s.name">
<article class="reveal" :style="{'--i':i}">
<button class="text-left w-full group" :aria-controls="'scope-'+i" @click="toggleService(i)" :aria-expanded="expanded===i">
<div class="photo overflow-hidden"><span>0{{i+1}}</span><img class="w-full aspect-[1.55] object-cover transition-transform duration-700 group-hover:scale-105" :src="s.image" alt=""></div>
<div class="flex items-center justify-between mt-6"><h3>{{s.name}}</h3><Plus class="shrink-0 transition-transform" :class="{'rotate-45':expanded===i}"/></div><p class="scope">{{s.items.map(row=>row[0]).join(" · ")}}</p><span class="more">{{expanded===i?"Hide details":"View details"}} <ArrowDown :size="16"/></span>
</button>
</article>
<div v-show="expanded===i" :id="'scope-'+i" role="region" :aria-label="s.name" class="service-panel open md:col-span-3 md:order-last">
<div class="overflow-hidden">
<div class="service-inner">
<div class="eyebrow">{{s.label}}</div>
<h4>{{s.title}}<i>.</i></h4>
<p class="lead">{{s.intro}}</p>
<ul class="grid md:grid-cols-3 gap-6 md:gap-9">
<li v-for="([title,copy],j) in s.items" :key="title" :style="{'--j':j}">
<span>0{{j+1}}</span><h5>{{title}}</h5><p>{{copy}}</p>
</li>
</ul>
<div class="handover">
<div><h5>{{s.process}}</h5>
<p>{{s.description}}</p></div>
<a href="#contact" class="btn small" @click="quote.include(i)">{{s.cta}} <ArrowUpRight :size="18"/></a>
</div>
</div>
</div>
</div>
</template>
</div></div>
</section>
<section id="about" class="blockpad">
<div class="wrap reveal grid md:grid-cols-2 items-center gap-10">
<svg class="drawing" viewBox="0 0 500 310" fill="none" stroke="currentColor">
<g v-for="n in 7" :key="n" :transform="'translate('+(n*26)+','+(95-n*13)+')'" :opacity="1-n*.09">
<path d="M10 208V90L155 10L300 90V208H10M10 90H300M155 10V90L82 50L10 90M155 90L228 50L300 90M10 99H300M10 200H300"/>
<path v-for="x in 9" :key="x" :d="'M'+(10+x*29)+' 99v101h4V99'"/></g>
<path d="M36 290L192 212M326 290L482 212M181 92L337 14M326 172L482 94M36 172L192 94"/></svg>
<div><div class="eyebrow">About WA Framing</div><h2>Based in Wanneroo<i>.</i></h2><p>Our team installs light gauge steel wall frames and roof trusses across Perth. Our carpenters fit doors, stairs and cabinetry. Our flooring team prepares subfloors and lays timber, carpet and tiles.</p><a href="#contact" class="mt-8 inline-flex gap-3 border-b pb-2">Talk to us <ArrowUpRight/></a></div>
</div></section>
<section id="contact" class="blockpad"><div class="wrap contact-grid"><div class="contact-copy">
<div class="eyebrow">Contact</div><h2>Get in touch<i>.</i></h2>
<p>Tell us what you’re planning. For drawings or specifications, email your plans directly to our team.</p>
<div class="grid gap-8 mt-10">

<div><small>Email</small><a class="hover:underline break-all" href="mailto:admin@waframing.com.au">admin@waframing.com.au</a></div>
<div><small>Address</small><a class="inline-flex gap-2 items-center hover:underline" :href="'https://www.google.com/maps/search/?api=1&query='+encodeURIComponent(address)" target="_blank" rel="noopener"><MapPin :size="19"/>{{address}}<ArrowUpRight :size="18"/></a></div>
</div></div><QuoteForm ref="quote" :services="services"/></div></section>
</main>
<footer class="wrap py-8 flex justify-between items-center text-sm">© 2026 WA Framing<a class="flex gap-2" href="#home">Back to top <ArrowUp :size="18"/></a></footer>
</template>
