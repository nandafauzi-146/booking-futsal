<div class="me">
    <div class="av">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
    <span>{{ auth()->user()->name }}</span>
</div>
<button type="button" class="lk" id="themeBtn" title="Ganti tema">
    <x-icon name="moon"/>Tema
</button>
<form method="POST" action="{{ route('logout') }}" class="lg">
    @csrf
    <button class="lk" type="submit"><x-icon name="logout"/>Logout</button>
</form>
