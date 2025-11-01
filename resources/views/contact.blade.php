@extends('layout')


   

@section("sadrzajStranice")
    <form>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" aria-describedby="emailHelp">
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control">
        </div>
        <div class="mb-3 ">
            <label for="exampleInputPassword1" class="form-label">Message</label>
            <input type="text" name="message" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d22812.724082512945!2d20.276634861651093!3d44.37999856765166!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x475a01e38180bed1%3A0x5a3eee289a456fee!2z0KHRgtCw0LTQuNC-0L0g0KTQmiDQmtC-0LvRg9Cx0LDRgNCw!5e0!3m2!1ssr!2s!4v1761996213713!5m2!1ssr!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
@endsection
