@extends('index')
@section('content')
    <div class="container py-4">
        <h2 class="mb-3 text-center">💬 چت با پشتیبانی</h2>
        <div class="card p-3">
            <div class="d-flex mb-2 gap-2">
                <input id="room" class="form-control w-auto" value="general" />
                <button id="switchRoom" class="btn btn-outline-secondary">تغییر روم</button>
            </div>
            <div id="messages" class="border rounded p-3" style="height: 360px; overflow-y:auto; background:#fafafa"></div>
            @auth('clients')
                <div class="input-group mt-3">
                    <input id="message" class="form-control" placeholder="پیام خود را بنویسید...">
                    <button id="send" class="btn btn-success">ارسال</button>
                </div>
            @else
                <div class="alert alert-info mt-3">برای ارسال پیام <a href="{{ route('login') }}">وارد شوید</a>.</div>
            @endauth
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function(){
            const messagesEl = document.getElementById('messages');
            const input = document.getElementById('message');
            const roomEl = document.getElementById('room');
            const switchBtn = document.getElementById('switchRoom');
            const sendBtn = document.getElementById('send');
            let room = roomEl ? roomEl.value : 'general';
            function renderMessage(m){
                const wrap = document.createElement('div'); wrap.className='mb-2';
                const bubble = document.createElement('div'); bubble.className='p-2 rounded-3'; bubble.style.maxWidth='70%'; bubble.style.whiteSpace='pre-wrap';
                if(m.role==='support'){ bubble.style.background='#111'; bubble.style.color='#fff'; bubble.style.marginRight='auto'; }
                else { bubble.style.background='#fff'; bubble.style.border='1px solid #e5e7eb'; bubble.style.marginLeft='auto'; }
                bubble.innerText = m.message; wrap.appendChild(bubble); messagesEl.appendChild(wrap); messagesEl.scrollTop = messagesEl.scrollHeight;
            }
            async function fetchMessages(){
                const res = await fetch(`{{ route('support.fetch') }}?room=`+encodeURIComponent(room));
                const data = await res.json(); messagesEl.innerHTML=''; (data.messages||[]).forEach(renderMessage);
            }
            async function sendMessage(){
                const text = input.value.trim(); if(!text) return;
                const res = await fetch(`{{ route('support.send') }}`, { method:'POST', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}','Content-Type':'application/json'}, body: JSON.stringify({room, message:text}) });
                const data = await res.json(); if(data.ok){ renderMessage(data.message); input.value=''; }
            }
            switchBtn && switchBtn.addEventListener('click', function(){ room = roomEl.value || 'general'; fetchMessages(); });
            sendBtn && sendBtn.addEventListener('click', sendMessage);
            setInterval(fetchMessages, 4000); fetchMessages();
        })();
    </script>
@endpush
