/**
 * @package		CGManifest system plugin
 * @author		ConseilGouz
 * @copyright	Copyright (C) 2026 ConseilGouz. All rights reserved.
 * @license		GNU/GPL v3; see LICENSE.php
 **/

document.addEventListener("DOMContentLoaded", function(){
    
    // Destroy button
    recreate = document.querySelector('#cgmanifestrecreate');
    apply = document.querySelector('#toolbar-apply');
    save = document.querySelector('#toolbar-save')
    if (!recreate) return; // not defined : ignore
    recreate.addEventListener('click',function() {
        const form = event.target.closest('form');
        if (form) {
            Joomla.submitbutton('plugin.apply', null, true);
        }
        recreate_manifest();
    })
    apply.addEventListener('click',function() {
        recreate_manifest();
    })
    save.addEventListener('click',function() {
        recreate_manifest();
    })
})    
function recreate_manifest() {    
    let cgmanifestrecreate = document.querySelector('#cgmanifestrecreate');
    cgmanifestrecreate.setAttribute("disabled",true);
    let box = document.createElement('div');
    let systemmsg = document.querySelector('#destroy_message');
    box.innerHTML = '<joomla-alert type="warning" role="alert" style="animation-name: joomla-alert-fade-in;"><div class="alert-heading"><span class="visually-hidden">info</span></div><div class="alert-wrapper"><div class="alert-message"><p>Recreate Manifest.json....</p><p style="text-align: center;margin-left: 10em;"><span class="switching"></span></div></div></joomla-alert>';
    systemmsg.appendChild(box);
    
	var csrf = Joomla.getOptions("csrf.token", "");
    let short = document.getElementById('jform_params_short');
    let sitename = document.getElementById('jform_params_sitename');
    let MetaDesc = document.getElementById('jform_params_MetaDesc');
    let starturl = document.getElementById('jform_params_starturl');
    let icon = document.getElementById('jform_params_icon');
    let bgcolor = document.getElementById('jform_params_bgcolor');
    let thcolor = document.getElementById('jform_params_thcolor');
    let display = document.getElementById('jform_params_display');
    data = 'short='+encodeURIComponent(short.value)+',sitename='+encodeURIComponent(sitename.value)
            +',MetaDesc='+encodeURIComponent(MetaDesc.value)+',starturl='+encodeURIComponent(starturl.value)
            +',icon='+encodeURIComponent(icon.value)
            +',bgcolor='+encodeURIComponent(bgcolor.value)+',thcolor='+encodeURIComponent(thcolor.value)
            +',display='+encodeURIComponent(display.value);
	var url = "?"+csrf+"=1&option=com_ajax&plugin=cgmanifest&task=recreate&format=raw&data="+data;
	Joomla.request({
		method : 'POST',
		url : url,
		onSuccess: function(data, xhr) {
            if (data != 'ok') {
                window.alert(data);
            }
            cgmanifestrecreate.removeAttribute("disabled");
            systemmsg.removeChild(box);
		},
		onError: function(message) {
            console.log(message.responseText);
            cgmanifestrecreate.removeAttribute("disabled");
            systemmsg.removeChild(box);
        }
	}) 
}
