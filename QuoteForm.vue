<script setup>
import {ref} from 'vue'
import {ArrowUpRight,Check} from 'lucide-vue-next'
const props=defineProps({services:Array})
const selected=ref([]), busy=ref(false), done=ref(false), error=ref(''), reference=ref('')
function include(i){
 if(!selected.value.includes(i))selected.value.push(i)
 done.value=false
 error.value=''
}
defineExpose({include})
async function send(e){
 if(busy.value)return
 const form=e.currentTarget
 error.value=''
 if(!selected.value.length){error.value='Please select at least one service.';form.querySelector('input').focus();return}
 const data=Object.fromEntries(new FormData(form))
 data.services=selected.value.map(i=>['steel','joinery','flooring'][i])
 busy.value=true
 try{
 const res=await fetch('/enquiry.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(data),signal:AbortSignal.timeout(25000)})
 const result=await res.json()
 if(!res.ok||!result.reference){error.value=result.error||'We could not confirm your enquiry. Please email us directly.';return}
 reference.value=result.reference
 done.value=true
 form.reset()
 selected.value=[]
 }catch{error.value='We could not confirm your enquiry. Please email us directly.'}
 finally{busy.value=false}
}
</script>
<template>
<div class="quote">
<div v-if="done" role="status" class="py-10">
<Check :size="36"/><h3>Thanks for your enquiry.</h3><p>We’ll be in touch using the details you provided. Your reference is {{reference}}.</p>
<button class="underline mt-6" @click="done=false">Send another enquiry</button>
</div>
<form v-else @submit.prevent="send">
<h3>Request a quote</h3>
<fieldset :disabled="busy">
<legend>Services <span>Choose one or more</span></legend>
<div class="choices">
<label v-for="(s,i) in props.services" :key="s.name"><input type="checkbox" v-model="selected" :value="i" @change="error=''">{{s.name}}</label>
</div>
<div class="fields">
<label>Full name<input name="name" required maxlength="100" autocomplete="name"></label>
<label>Email address<input type="email" name="email" required maxlength="200" autocomplete="email"></label>
<label>Phone <span>Optional</span><input name="phone" type="tel" autocomplete="tel" maxlength="30" pattern="[0-9+() .\-]{6,30}"></label>
<label>Project suburb <span>Optional</span><input name="suburb" maxlength="100" autocomplete="address-level2"></label>
</div>
<label hidden aria-hidden="true">Leave blank<input tabindex="-1" name="website" autocomplete="off"></label>
<label>Project details<textarea rows="4" name="details" required minlength="10" maxlength="4000" placeholder="Tell us about the work, approximate size and preferred start date."></textarea></label>
</fieldset>
<div class="warning" v-if="error" role="alert">{{error}} <a class="underline" href="mailto:admin@waframing.com.au">admin@waframing.com.au</a></div>
<div class="flex gap-5 flex-wrap items-center justify-between mt-6">
<span class="max-w-60">We’ll use your details to respond to this enquiry.</span>
<button class="btn" :disabled="busy">{{busy?'Sending…':'Send enquiry'}} <ArrowUpRight :size="18"/></button>
</div>
</form>
</div>
</template>
<style scoped>
.quote{background:white;padding:clamp(22px,3.4vw,54px);border:1px solid #dcd8d0;border-top:3px solid #aa8e5c;font-size:15px;font-weight:650;letter-spacing:-.01em;box-shadow:0 18px 44px #20293408}
.quote h3{min-height:0;margin-bottom:26px;font-size:clamp(26px,2.2vw,40px)}
span{font-size:13px;font-weight:500;color:#55616c}
legend span,label span{margin-left:6px}
.choices{display:grid;gap:8px;margin-top:12px}
.choices label{display:flex;gap:12px;align-items:center;border:1px solid #d8d9d9;padding:12px 15px;cursor:pointer}
.choices label:has(:checked){background:#f6f2eb;border-color:#9a8158}
input[type=checkbox]{accent-color:#183146;width:17px;height:17px;flex:none}
.fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;margin:23px 0 18px}
input:not([type=checkbox]),textarea{display:block;width:100%;border:1px solid #cdd1d2;background:#fdfdfc;padding:12px;margin-top:7px;border-radius:2px;font-size:16px;font-weight:450}
input:focus-visible,textarea:focus-visible{outline:2px solid #967442;outline-offset:1px}
textarea{resize:vertical}
.btn{background:#132b3d;color:white;border-radius:3px}
.btn:hover{background:#304d60}
.btn:disabled{opacity:.65}
.warning{color:#892e1e;margin-top:18px;overflow-wrap:anywhere}
@media(max-width:620px){.fields{grid-template-columns:1fr}.btn{width:100%;justify-content:space-between}}
</style>
