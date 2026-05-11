@extends('layouts.account.index')
@section('account-content')
<div class="col-md-9">
    <div id="personal-info" class="p-4 bg-white rounded shadow-lg">
        <h3 class="mb-4">Password</h3>
        <form>
            <div class="mb-3">
                <label for="current_password" class="form-label text-dark">Current Password</label>
                <input type="password" class="form-control" id="current_password" placeholder="Enter current password" onfocus="this.style.borderColor='#E15923';" onblur="this.style.borderColor='';">
            </div>
            <div class="row mb-3">
                <div class="col-md-6">
                    <label for="password" class="form-label text-dark">New Password</label>
                    <input type="password" class="form-control" id="password" placeholder="Enter new password" onfocus="this.style.borderColor='#E15923';" onblur="this.style.borderColor='';">
                </div>
                <div class="col-md-6">
                    <label for="password_confirmation" class="form-label text-dark">Confirm Password</label>
                    <input type="password" class="form-control" id="password_confirmation" placeholder="Confirm your new password" onfocus="this.style.borderColor='#E15923';" onblur="this.style.borderColor='';">
                </div>
            </div>
            <div class="row mb-3">
                <div>
                    <label for="" class="text-dark">Password Requirements :</label>
                    <ol style="list-style-type: inherit;">
                        <li id="req-length" class="text-danger">At least 8 characters</li>
                        <li id="req-upper" class="text-danger">At least one uppercase letter</li>
                        <li id="req-lower" class="text-danger">At least one lowercase letter</li>
                        <li id="req-number" class="text-danger">At least one number</li>
                        <li id="req-special" class="text-danger">At least one special character</li>
                    </ol>
                </div>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary" style="background-color: #E15923; border-color:#E15923; color: white">Save Changes</button>
                <button type="reset" class="btn btn-primary" style="background-color: white; border-color:#E15923; color: #E15923">Cancel</button>
            </div>
        </form>
    </div>
</div>

{{-- validasi password --}}
<script>
document.getElementById("password").addEventListener("input", function () {
    const pwd = this.value;

    // cek aturan
    document.getElementById("req-length").className = pwd.length >= 8 ? "text-success" : "text-danger";
    document.getElementById("req-upper").className = /[A-Z]/.test(pwd) ? "text-success" : "text-danger";
    document.getElementById("req-lower").className = /[a-z]/.test(pwd) ? "text-success" : "text-danger";
    document.getElementById("req-number").className = /[0-9]/.test(pwd) ? "text-success" : "text-danger";
    document.getElementById("req-special").className = /[^A-Za-z0-9]/.test(pwd) ? "text-success" : "text-danger";
});
</script>
@endsection