
// Simple client-side validation for request_asset form
document.addEventListener('DOMContentLoaded', function(){
  var form = document.getElementById('requestForm');
  if(!form) return;
  form.addEventListener('submit', function(e){
    var at = document.getElementById('asset_type');
    var details = document.getElementById('details');
    if(!at.value.trim()){
      alert('Please select an asset type.');
      at.focus();
      e.preventDefault();
      return false;
    }
    if(details.value.trim().length < 5){
      alert('Please enter more details (at least 5 characters).');
      details.focus();
      e.preventDefault();
      return false;
    }
    // disable submit to prevent double submits
    var btn = form.querySelector('button[type=submit]');
    if(btn) btn.disabled = true;
  });
});
