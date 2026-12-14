<script setup>
import {ref,onMounted} from 'vue'
import {ArrowUpRight,ArrowDown,ArrowRight,ArrowLeft,ArrowUp,Menu,X,Plus,MapPin} from 'lucide-vue-next'
import blue from './blue.webp'
import fixing from './fixing.webp'
import flooring from './flooring.webp'
const services=[
 {name:'Steel Wall Frames & Roof Trusses',lines:['Steel Wall Frames','& Roof Trusses'],tag:'Steel Trusses',image:blue,summary:'We install lightweight steel frames and roof trusses across Perth.',items:[
 ['Steel Wall Frames','We set out load-bearing walls and non-load-bearing partitions to suit the floor plan. We check frame dimensions, door and window openings, and alignment as we assemble each prefabricated section.'],
 ['Custom Roof Trusses','We work with your design team and engineers to coordinate fabrication for the roof shape and spans on your plans. Lightweight steel trusses arrive ready to lift into position, reducing on-site cutting and assembly.'],
 ['Bracing & Tie-Downs','We install the specified wall bracing, roof bracing and tie-downs. Before handover, we check the connections between the roof, wall frames and supporting structure against the engineering drawings.']]},
 {name:'Carpentry & Joinery',lines:['Carpentry','& Joinery'],tag:'Fixing Carpentry',image:fixing,summary:'We fit doors and trims, build custom stairs and install made-to-measure cabinetry.',items:[
 ['Fixing & Finishing Carpentry','Internal doors, window and door frames, skirting boards, architraves and wall linings.'],
 ['Custom Timber Staircases','Stair construction and cladding, including treads, handrails and balustrades.'],
 ['Custom Cabinetry & Joinery','Fitted cabinets and built-in storage for kitchens, bathrooms and laundries.']]},
 {name:'Tiles and Flooring',lines:['Tiles and','Flooring'],tag:'Floor Finishes',image:flooring,summary:'We prepare subfloors and install timber flooring, carpet and tiles.',items:[
 ['Structural Flooring Systems','Subfloor alignment and levelling, followed by solid hardwood, engineered timber or laminate flooring.'],
 ['Premium Carpeting','Acoustic carpet tiles and broadloom carpet for homes and commercial spaces.'],
 ['Tile Installation','Porcelain, ceramic and natural stone tiling for walls and floors, including wet areas.']]}
]
function toggleService(i){
 expanded.value=expanded.value===i ? -1 : i
 if(expanded.value===0){
   requestAnimationFrame(()=>document.getElementById('scope-0').scrollIntoView({block:'start'}))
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
onMounted(()=>{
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
<img v-for="(s,i) in services" :key="s.name" :src="s.image" alt="" :class="{visible:i===slide}" class="absolute inset-0 size-full object-cover">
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
<div class="flex items-center gap-3"><div class="count flex items-center gap-4 mr-4" aria-live="polite"><span class="sr-only">{{services[slide].name}}</span>0{{slide+1}}<div class="track"><div :style="{transform:'translateX('+slide*100+'%)'}"></div></div><span class="opacity-60">03</span></div>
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
<div v-if="i" :id="'scope-'+i" class="details" :aria-hidden="expanded!==i" :class="{open:expanded===i}"><ul class="overflow-hidden"><li v-for="([title,copy],j) in s.items" :style="{'--j':j}" :key="title"><strong>{{title}}</strong><p>{{copy}}</p></li></ul></div>
</article>
<div v-if="i===0" id="scope-0" class="details steel-panel md:col-span-3 md:order-last" :class="{open:expanded===0}" :inert="expanded!==0">
<div class="overflow-hidden">
<div class="steel-inner">
<div class="eyebrow">Light gauge steel</div>
<h4>Wall and roof installation<i>.</i></h4>
<p class="lead">We install light gauge steel framing for new builds and renovations across Perth, from individual homes to commercial projects.</p>
<ul class="grid md:grid-cols-3 gap-6 md:gap-9">
<li v-for="([title,copy],j) in s.items" :key="title" :style="{'--j':j}">
<span>0{{j+1}}</span><h5>{{title}}</h5><p>{{copy}}</p>
</li>
</ul>
<div class="handover">
<div><h5>From plans to handover</h5>
<p>For complex layouts or staged renovations, we review the drawings with you before fabrication, agree on delivery dates and sequence the work around other trades. We keep you updated through installation and walk you through the finished frame.</p></div>
<a href="#contact" class="btn small">Discuss your build <ArrowUpRight :size="18"/></a>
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
<section id="contact" class="blockpad"><div class="wrap reveal">
<div class="eyebrow">Contact</div><h2>Get in touch<i>.</i></h2>
<p>For a quote, include your suburb, plans and preferred start date.</p>
<div class="grid md:grid-cols-[1fr_1fr_1.6fr] gap-7 mt-14">
<div><small>Phone · Placeholder</small>04XX XXX XXX</div>
<div><small>Email · Placeholder</small>hello@example.com</div>
<div><small>Address</small><a class="inline-flex gap-2 items-center hover:underline" :href="'https://www.google.com/maps/search/?api=1&query='+encodeURIComponent(address)" target="_blank" rel="noopener"><MapPin :size="19"/>{{address}}<ArrowUpRight :size="18"/></a></div>
</div></div></section>
</main>
<footer class="wrap py-8 flex justify-between items-center text-sm">© 2026 WA Framing<a class="flex gap-2" href="#home">Back to top <ArrowUp :size="18"/></a></footer>
</template>


