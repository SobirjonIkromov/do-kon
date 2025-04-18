@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <h4><i class="bi bi-bell"></i> Telegram Xabarlari</h4>
            <span class="badge bg-danger" id="new-count">{{ $newCount }} yangi</span>
        </div>

        <ul class="list-group" id="notification-list">
            @foreach ($messages as $message)
                <li class="list-group-item @if (!$message->is_read) list-group-item-warning @else list-group-item-success @endif"
                    id="message-{{ $message->id }}">
                    <div class="fw-bold">{{ $message->user_name }}</div>
                    <div>{{ $message->text }}</div>
                    @if ($message->caption)
                        <div class="mt-2">
                            <strong>Izoh:</strong> {{ $message->caption }}
                        </div>
                    @endif
                    @if ($message->file_path)
                        <div class="gap-3 mt-3 d-flex align-items-center">
                            {{-- Fayl nomi --}}
                            <span><strong>Fayl nomi:</strong> {{ basename($message->file_path) }}</span>

                            {{-- Faylni ko‘rish tugmasi --}}
                            <a href="{{ secure_asset($message->file_path) }}" target="_blank" class="stylish-btn d-inline-block"
                                style="outline: none; box-shadow: none; border: none;">
                                <i class="bi bi-eye me-1"></i>
                            </a>
                            {{-- Faylni yuklab olish tugmasi --}}
                            <a href="{{ route('admin.download', ['filename' => basename($message->file_path)], true) }}"
                                class="btn btn-success ms-2"
                                download>
                                <i class="bi bi-download"></i>
                             </a>
                        </div>
                    @endif

                    <form action="{{ route('admin.notifications.reply') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="chat_id" value="{{ $message->chat_id }}">

                        <!-- Javob matnini kiritish -->
                        <div class="form-group">
                            <textarea class="form-control" name="reply_text" rows="3" placeholder="Javob yozing..."></textarea>
                        </div>

                        <!-- Faylni tanlash -->
                        <div class="mt-2 form-group">
                            <label for="file">Faylni tanlang</label>
                            <input type="file" class="form-control" name="file" id="file"
                                onchange="previewFile()">
                        </div>

                        <!-- Faylni preview qilish va ko'z tugmasi -->
                        <div id="file-preview" class="mt-3" style="display: none;"></div>

                        <!-- Yuborish tugmasi -->
                        <button type="submit" class="mt-2 btn btn-custom">Javob yuborish</button>
                    </form>




                    @if ($message->is_read)
                        <span class="mt-2 badge bg-success">O'qilgan</span>
                    @else
                        <span class="mt-2 badge bg-warning">Yangi</span>
                    @endif

                    <!-- Xabar yuborilgan vaqtini tagiga joylashtirish -->
                    <small class="mt-2 text-muted d-block">{{ $message->created_at->diffForHumans() }}</small>
                </li>
            @endforeach
        </ul>
        <style>
            .stylish-btn {
                background-color: none;
                color: #000000;
                padding: 8px 16px;
                border-radius: 12px;
                text-decoration: none;
                transition: background-color 0.3s ease, transform 0.2s ease;
                font-size: 14px;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .stylish-btn:hover {
                background-color: #d6d5e1;
                transform: translateY(-2px);
                color: #000000;
            }

            .stylish-btn i {
                font-size: 16px;
                vertical-align: middle;
            }

            /* Yuborish tugmasi uchun maxsus stil */
            .btn-custom {
                position: absolute;
                /* Formaning o'ng pastki burchagiga joylashadi */
                bottom: 10px;
                /* Pastdan 20px masofa */
                right: 20px;
                /* O'ngdan 20px masofa */
                background-color: #4CAF50;
                /* Yashil fon */
                color: white;
                /* Oq rangli matn */
                font-size: 15px;
                /* Matn o‘lchamini kattalashtirish */
                border-radius: 50px;
                /* Yuborish tugmasining burchaklarini yumshatish */
                padding: 10px 20px;
                /* Tugma ichidagi bo‘sh joy */
                box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.1);
                /* Tugma atrofida yumshoq soyali effekt */
                transition: all 0.3s ease;
                /* Hover effekti uchun sekin o‘tish */
            }

            /* Hover effekti */
            .btn-custom:hover {
                background-color: #45a049;
                /* Hoverda rangni ozgina o‘zgartirish */
                transform: scale(1.1);
                /* Tugmani kattalashtirish */
            }
        </style>
        <script>

            function previewFile() {
                const previewContainer = document.getElementById('file-preview');
                const fileInput = document.getElementById('file');
                const file = fileInput.files[0];

                previewContainer.innerHTML = ''; // avvalgi previewni tozalash

                if (file) {
                    previewContainer.style.display = 'block'; // faqat fayl tanlanganda ko‘rsatamiz

                    const fileName = document.createElement('span');
                    fileName.textContent = file.name;
                    fileName.classList.add('me-2');

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.innerHTML = '&times;';
                    removeBtn.classList.add('btn', 'fs-3');
                    removeBtn.style.width = '30px';
                    removeBtn.style.height = '30px';
                    removeBtn.style.borderRadius = '50%';
                    removeBtn.style.padding = '0';
                    removeBtn.style.lineHeight = '1';
                    // Stilni to‘g‘ridan-to‘g‘ri belgilash
                    removeBtn.style.border = 'none';
                    removeBtn.style.outline = 'none';
                    removeBtn.style.boxShadow = 'none';

                    // Fokuslangan paytda ham border ko‘rinmasligi uchun "focus" eventda ham style o‘rnatamiz:
                    removeBtn.addEventListener('focus', function() {
                        removeBtn.style.outline = 'none';
                        removeBtn.style.boxShadow = 'none';
                        removeBtn.style.border = 'none';
                    });
                    removeBtn.style.alignItems = 'center';
                    removeBtn.style.justifyContent = 'center';
                    removeBtn.style.lineHeight = '1';
                    removeBtn.onclick = function() {
                        fileInput.value = '';
                        previewContainer.innerHTML = '';
                        previewContainer.style.display = 'none'; // fayl o‘chirilganda yana yashiramiz
                    };

                    previewContainer.appendChild(fileName);
                    previewContainer.appendChild(removeBtn);
                } else {
                    previewContainer.style.display = 'none';
                }
            }


            // Faylni ochish uchun yordamchi funksiya
            {{--  function openFile(file, fileType, fileSrc) {
                if (fileType === 'image') {
                    const imageWindow = window.open('', '_blank');
                    imageWindow.document.write(`<img src="${fileSrc}" style="width: 100%; height: auto;"/>`);
                } else if (fileType === 'video') {
                    const videoWindow = window.open('', '_blank');
                    videoWindow.document.write(`<video src="${fileSrc}" controls style="width: 100%; height: auto;"></video>`);
                } else if (file.type === 'application/pdf') {
                    const pdfWindow = window.open('', '_blank');
                    pdfWindow.document.write(`<iframe src="${fileSrc}" width="100%" height="100%"></iframe>`);
                } else {
                    alert('Fayl turi ko\'rish uchun qo\'llab-quvvatlanmaydi!');
                }
            }  --}}
        </script>
        <div class="mt-3">
            {{ $messages->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection


{{--  @push('styles')  --}}
<style>
    #file-preview {
        min-height: none;
        padding: 15px;
        border: 1px dashed #ccc;
        border-radius: 10px;
        background-color: #f8f9fa;
    }

    /* O'qilgan xabarlar uchun ochiqroq sarg'ish rang */
    .list-group-item-warning {
        background-color: #fff3cd !important;
    }

    /* O'qilgan xabarlarni ajratib ko'rsatish uchun rang o'zgartirish */
    .list-group-item-success {
        background-color: #f5f9f5 !important;
    }

    .file-hover-icon {
        transition: color 0.3s ease-in-out;
        /* sekin o‘tish effekti */
    }

    /* Fayl ikonkalari uchun maxsus o'lcham */
    .file-hover-icon:hover {
        color: rgb(209, 56, 56) !important;
        /* Qizil rangga kiradi */

    }
</style>
{{--  @endpush  --}}


@push('scripts')
    <script>
        // Echo channel
        Echo.channel('telegram-messages')
            .listen('.message.received', (e) => {
                const message = e.message;
                const list = document.getElementById('notification-list');

                const li = document.createElement('li');
                li.className = "list-group-item";

                // Agar xabar o'qilmagan bo'lsa, sarg'ish fon qo'shish
                li.classList.add('list-group-item-warning');

                li.innerHTML = `
                <div class="fw-bold">@${message.from.username || 'No username'}</div>
                <div>${message.text || ''}</div>
                <button class="mt-2 btn btn-secondary mark-read-btn" data-message-id="${message.id}">O'qilgan deb belgilash</button>
                <small class="mt-2 text-muted d-block">Yangi xabar</small>
            `;

                list.prepend(li);

                // Yangilar sonini oshirish
                let countBadge = document.getElementById('new-count');
                let count = parseInt(countBadge.innerText) || 0;
                countBadge.innerText = count + 1;
            });
    </script>
@endpush
