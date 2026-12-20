<footer class="py-4 mt-auto text-white" style="background-color: #152822;">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3 text-center text-md-start">
        <div>
            <div class="d-inline-flex align-items-center fw-bold fs-5 mb-1">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 me-2" style="width: 30px; height: 30px; background-color: #108a65; color: #fff;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" viewBox="0 0 16 16">
                        <path d="M8.354 1.146a.5.5 0 0 0-.708 0l-6 6A.5.5 0 0 0 1.5 7.5v7a.5.5 0 0 0 .5.5h4.5a.5.5 0 0 0 .5-.5v-4h2v4a.5.5 0 0 0 .5.5H14a.5.5 0 0 0 .5-.5v-7a.5.5 0 0 0-.146-.354L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293zM2.5 14V7.707l5.5-5.5 5.5 5.5V14H10v-4a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5v4z"/>
                    </svg>
                </span>
                <span>мастер<span class="text-brand">дом</span></span>
            </div>
            <div class="small text-white-50">Помогаем находить специалистов для вашего дома.</div>
        </div>
        <div class="d-flex flex-wrap justify-content-center gap-3 small">
            <a href="{{ route('services') }}" class="text-white-50 text-decoration-none">Услуги</a>
            <a href="{{ route('executors') }}" class="text-white-50 text-decoration-none">Исполнители</a>
            <a href="{{ route('how') }}" class="text-white-50 text-decoration-none">Как это работает</a>
            <a href="{{ route('contacts') }}" class="text-white-50 text-decoration-none">Контакты</a>
        </div>
    </div>
</footer>
