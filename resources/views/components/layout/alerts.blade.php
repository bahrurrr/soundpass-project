@if(session('success'))
    <div class="sp-alert sp-alert-success" role="status">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="sp-alert sp-alert-error" role="alert">{{ session('error') }}</div>
@endif
@if($errors->any())
    <div class="sp-alert sp-alert-error" role="alert">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
