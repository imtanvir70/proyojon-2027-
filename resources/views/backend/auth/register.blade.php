<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>Register | Solve IT</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
<style>
:root{
  --accent:#6366f1;
  --accent-rgb:99,102,241;
  --radius:20px;
  --text:#0f172a;
  --glass:rgba(255,255,255,.75);
  --bg1:#eef2ff;
  --bg2:#f3f6fb;
}
[data-bs-theme="dark"]{
  --text:#e2e8f0;
  --glass:rgba(15,23,42,.7);
  --bg1:#020617;
  --bg2:#0f172a;
}
body{
  font-family:"Outfit",sans-serif;
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  overflow:hidden;
  background: radial-gradient(circle at top left, var(--bg1), var(--bg2));
  color:var(--text);
}
.blob{
  position:absolute;
  width:400px;
  height:400px;
  background:var(--accent);
  filter:blur(120px);
  opacity:.25;
  border-radius:50%;
  animation: float 8s ease-in-out infinite;
}
.blob.one{top:-100px;left:-100px;}
.blob.two{bottom:-120px;right:-120px;}
@keyframes float{
  0%,100%{transform:translateY(0);}
  50%{transform:translateY(40px);}
}
.card-glass{
  width:100%;
  max-width:420px;
  padding:2.2rem;
  border-radius:var(--radius);
  background:var(--glass);
  backdrop-filter:blur(18px);
  border:1px solid rgba(255,255,255,.15);
  box-shadow:0 25px 70px rgba(0,0,0,.18);
  z-index:2;
}
.brand{
  font-size:28px;
  font-weight:800;
  color:var(--accent);
  text-align:center;
  margin-bottom:10px;
}
.subtitle{
  text-align:center;
  opacity:.7;
  margin-bottom:25px;
}
.form-control{
  height:52px;
  border-radius:14px;
  border:1px solid rgba(0,0,0,.08);
  background:transparent;
}
.form-control:focus{
  border-color:var(--accent);
  box-shadow:0 0 0 4px rgba(var(--accent-rgb),.15);
}
.btn-primary{
  background:var(--accent);
  border:none;
  height:52px;
  border-radius:14px;
  font-weight:600;
}
.btn-primary:hover{
  background:#4f46e5;
}
.small-link{
  color:var(--accent);
  font-weight:600;
  text-decoration:none;
}
</style>
</head>
<body>
<div class="blob one"></div>
<div class="blob two"></div>
<div class="card-glass">
  <div class="brand">Solve IT</div>
  <div class="subtitle">Create a new account</div>
  <form id="registerForm">
    <div class="mb-3">
      <input type="text" class="form-control" name="name" placeholder="Full Name" required>
    </div>
    <div class="mb-3">
      <input type="email" class="form-control" name="email" placeholder="Email address" required>
    </div>
    <div class="mb-3">
      <input type="password" class="form-control" name="password" placeholder="Password" required>
    </div>
    <div class="d-flex justify-content-center mb-3">
      <a href="{{ route('login') }}" class="small-link">Already have an account? Sign In</a>
    </div>
    <button class="btn btn-primary w-100" type="submit" id="btnSubmit">Register</button>
  </form>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function() {
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });
    $('#registerForm').submit(function(e) {
        e.preventDefault();
        let btn = $('#btnSubmit');
        btn.prop('disabled', true).text('Processing...');
        $.ajax({
            url: "{{ route('registerProcess') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                if(res.status === 200) {
                    Swal.fire({ icon: 'success', title: 'Success', text: res.message, timer: 1500, showConfirmButton: false });
                    setTimeout(() => { window.location.href = '/login'; }, 1500);
                } else if(res.status === 500) {
                    console.error("Backend Error: ", res.message);
                    Swal.fire({ icon: 'error', title: 'Database/Server Error', text: res.message });
                    btn.prop('disabled', false).text('Register');
                } else {
                    Swal.fire({ icon: 'error', title: 'Oops...', text: res.message });
                    btn.prop('disabled', false).text('Register');
                }
            },
            error: function(xhr, status, error) {
                console.error("XHR Response:", xhr.responseText);
                Swal.fire({ icon: 'error', title: 'Critical Error', text: 'Check console log for details.' });
                btn.prop('disabled', false).text('Register');
            }
        });
    });
});
</script>
</body>
</html>