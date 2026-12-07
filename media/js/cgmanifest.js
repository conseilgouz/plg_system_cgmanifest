/**
 * @package		CGManifest system plugin
 * @author		ConseilGouz
 * @copyright	Copyright (C) 2026 ConseilGouz. All rights reserved.
 * @license		GNU/GPL v3; see LICENSE.php
 **/

document.addEventListener("DOMContentLoaded", function(){
    
    // Destroy button
    recreate = document.querySelector('#cgmanifestrecreate');
    if (!recreate) return; // not defined : ignore
    recreate.addEventListener('click',function() {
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
	var url = "?"+csrf+"=1&option=com_ajax&plugin=cgmanifest&task=recreate&format=raw";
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
