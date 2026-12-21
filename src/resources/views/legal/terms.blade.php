{{--
    서비스 이용약관 = 앱의 EULA (App Store 심사 5.1.5 대응, 2026-10-15 3차 반려).

    🔴 초안이고 법률 검토를 받지 않았다.

    🔑 영문 요약을 «같은 페이지»에 둔다. 심사자는 한국어를 읽지 못하고, 별도 문서로 두면
       두 벌이 어긋난다. 내용을 고치면 제2·3·4조와 영문을 «같이» 고친다.
    🔑 면책은 회사의 고의·과실 책임을 없애지 않는다 — 전부 면책 조항은 약관규제법상 무효가 될 수 있다.
    ⚠️ 여기 적은 동작(누가 위치를 받는가)은 실제 채널 권한과 같아야 한다 (ADR-0004).
    ⚠️ 동의 체크박스(ConsentType)에는 넣지 않았다. 넣으면 기존 사용자 전원이 재동의 전까지
       위치 공유가 막힌다. 가입 화면에서는 고지로 받는다.
--}}
<x-layouts.app title="GPS119 - 서비스 이용약관" heading="서비스 이용약관" :back="url()->previous()">
    <article class="space-y-7 pb-10 text-[15px] leading-relaxed text-ink-700">

        <p class="rounded-2xl bg-ink-50 p-4 text-sm text-ink-600">
            이 약관은 세이브미(이하 &lsquo;회사&rsquo;)가 제공하는 GPS119 앱과 웹 서비스의
            최종 사용자 사용권 계약(EULA)입니다.
            <a href="#english" class="font-bold text-brand-600 underline underline-offset-2">English</a>
        </p>

        <div class="rounded-2xl border-2 border-danger-200 bg-danger-50 p-4 text-sm text-danger-700">
            <p class="font-extrabold">생명이 위급하면 먼저 119에 전화하세요.</p>
            <p class="mt-1">
                GPS119의 구조요청은 <strong>국가 119(소방청)에 접수되지 않습니다.</strong>
                참가한 행사의 상황실로 전달됩니다.
            </p>
            <a href="tel:119" class="mt-2 inline-block font-extrabold underline underline-offset-2">119 전화 걸기</a>
        </div>

        <section class="space-y-2">
            <h2 class="text-lg font-extrabold text-ink-950">제1조 (사용권)</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li>회사는 이용자에게 본인의 기기에서 GPS119를 사용할 수 있는 비독점적이고 양도할 수 없는 사용권을 부여합니다.</li>
                <li>앱을 설치하거나 회원가입하여 이용하면 이 약관에 동의한 것으로 봅니다. 동의하지 않으면 이용을 중단하고 계정을 삭제할 수 있습니다.</li>
                <li>앱을 복제·변조하거나 서비스 운영을 방해해서는 안 됩니다.</li>
            </ul>
        </section>

        <section class="space-y-2">
            <h2 class="text-lg font-extrabold text-ink-950">제2조 (제공하는 서비스)</h2>
            <p>GPS119는 행사 주최 측이 자체 안전 인력을 운영하는 데 쓰는 도구입니다.</p>
            <ul class="list-disc space-y-1 pl-5">
                <li><strong class="text-ink-900">구조요청</strong> — 이용자가 버튼을 누르면 그 시점의 위치와 연락처를 해당 행사의 상황실에 전달</li>
                <li><strong class="text-ink-900">위치 공유</strong> — 행사 참가자가 공유를 켠 동안 위치를 상황실 지도에 표시</li>
                <li><strong class="text-ink-900">출동 지령</strong> — 상황실이 배정한 구급대원에게 요청 위치와 연락처를 전달</li>
            </ul>
        </section>

        <section class="space-y-2">
            <h2 class="text-lg font-extrabold text-ink-950">제3조 (서비스 범위에 대한 고지)</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li>GPS119는 <strong class="text-ink-900">국가 119·112 등 공공 긴급신고를 대체하지 않으며</strong>, 공공기관에 자동으로 신고하지 않습니다.</li>
                <li>회사는 의료·구급 서비스 제공자가 아닙니다. 현장 대응은 행사 주최 측과 그 안전 인력이 수행합니다.</li>
                <li>출동 여부, 도착 시간, 구조 결과를 보장하지 않습니다. 행사 운영 시간이 아니면 요청을 확인할 인력이 없을 수 있습니다.</li>
                <li>요청 후 응답이 없거나 상황이 위급하면 기다리지 말고 119에 전화해야 합니다.</li>
            </ul>
        </section>

        <section class="space-y-2">
            <h2 class="text-lg font-extrabold text-ink-950">제4조 (위치와 통신의 한계)</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li>위치는 기기의 GPS 성능, 지형, 실내·지하 여부에 따라 실제와 다를 수 있습니다.</li>
                <li>통신이 끊기거나, 배터리가 방전되거나, 위치 권한 또는 공유가 꺼져 있으면 요청이나 위치가 전달되지 않을 수 있습니다.</li>
                <li>푸시 알림은 기기 설정과 통신 상태에 따라 늦거나 도착하지 않을 수 있습니다.</li>
            </ul>
        </section>

        <section class="space-y-2">
            <h2 class="text-lg font-extrabold text-ink-950">제5조 (이용자의 의무)</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li>실제로 도움이 필요할 때만 구조를 요청하고, 연락 가능한 전화번호를 사용해야 합니다.</li>
                <li>다른 사람의 위치와 연락처를 구조 목적 외로 이용해서는 안 됩니다.</li>
            </ul>
        </section>

        <section class="space-y-2">
            <h2 class="text-lg font-extrabold text-ink-950">제6조 (책임)</h2>
            <ul class="list-disc space-y-1 pl-5">
                <li>회사는 제3조와 제4조에 적은 한계로 생긴 손해에 대해 관련 법령이 허용하는 범위에서 책임을 지지 않습니다.</li>
                <li>회사의 고의 또는 과실로 생긴 손해에 대한 책임과, 법령이 보장하는 이용자의 권리는 제한되지 않습니다.</li>
            </ul>
        </section>

        <section class="space-y-2">
            <h2 class="text-lg font-extrabold text-ink-950">제7조 (개인정보와 계정 삭제)</h2>
            <p>
                개인정보와 위치정보의 처리는
                <a href="{{ route('legal.privacy') }}" class="font-bold text-brand-600 underline underline-offset-2">개인정보처리방침</a>과
                <a href="{{ route('legal.location-terms') }}" class="font-bold text-brand-600 underline underline-offset-2">위치기반서비스 이용약관</a>에
                따릅니다. 계정은 프로필의 「계정 삭제」에서 언제든지 삭제할 수 있습니다.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="text-lg font-extrabold text-ink-950">제8조 (앱 마켓)</h2>
            <p>
                이 약관은 회사와 이용자 사이의 계약이며 Apple 또는 Google은 당사자가 아닙니다.
                앱의 유지보수, 지원, 이용자의 청구에 대한 책임은 회사에 있습니다.
                App Store에서 받은 앱은 Apple 미디어 서비스 약관의 사용 규칙을 따라야 하며,
                Apple과 그 자회사는 이 약관의 제3자 수익자로서 이를 집행할 수 있습니다.
            </p>
        </section>

        <section class="space-y-2">
            <h2 class="text-lg font-extrabold text-ink-950">제9조 (준거법과 문의)</h2>
            <p>이 약관은 대한민국 법을 따릅니다.</p>
            <div class="rounded-2xl border border-ink-100 p-4 text-sm">
                <p>상호: 세이브미</p>
                <p class="mt-1">사업자등록번호: 852-08-02915</p>
                <p class="mt-1">연락처: <a href="mailto:gwamb119@gmail.com" class="text-brand-600 underline underline-offset-2">gwamb119@gmail.com</a></p>
            </div>
            <p class="text-sm font-bold text-ink-900">시행일: 2026년 12월 21일</p>
        </section>

        <section id="english" lang="en" class="space-y-3 border-t border-ink-100 pt-6">
            <h2 class="text-lg font-extrabold text-ink-950">End User License Agreement (English summary)</h2>
            <p>
                This is the agreement between you and SaveMe (세이브미, &ldquo;we&rdquo;) for the GPS119 app and website.
                The Korean text above prevails if the two differ.
            </p>
            <div class="rounded-2xl border-2 border-danger-200 bg-danger-50 p-4 text-sm text-danger-700">
                <p class="font-extrabold">In a life-threatening emergency, call 119 first.</p>
                <p class="mt-1">
                    A GPS119 rescue request is <strong>not</strong> received by Korea&rsquo;s national 119 service.
                    It goes to the control room of the event you joined.
                </p>
            </div>
            <ul class="list-disc space-y-1 pl-5">
                <li><strong class="text-ink-900">License.</strong> We grant you a non-exclusive, non-transferable license to use GPS119 on devices you own or control. By installing the app or signing up, you accept this agreement.</li>
                <li><strong class="text-ink-900">Services offered.</strong> GPS119 is a tool event organizers use to run their own on-site safety staff. It (1) sends your location and contact number to the event control room when you request rescue, (2) shows your location on the control-room map while you keep sharing on, and (3) passes the request location to the medic the control room assigns.</li>
                <li><strong class="text-ink-900">Service disclaimer.</strong> GPS119 does not replace 119, 112 or any public emergency service and does not notify them automatically. We are not a medical or ambulance provider. The organizer and its staff carry out the on-site response. We do not guarantee dispatch, arrival time or outcome, and requests may go unanswered outside event hours. If you get no response, call 119.</li>
                <li><strong class="text-ink-900">Location and network limits.</strong> Location can be inaccurate because of the device, terrain or being indoors. Requests, locations and push notifications can be delayed or lost if there is no network, the battery is empty, or location permission or sharing is off.</li>
                <li><strong class="text-ink-900">Your responsibilities.</strong> Request rescue only when you need help, use a reachable phone number, and do not use other people&rsquo;s location or contact details for any other purpose.</li>
                <li><strong class="text-ink-900">Liability.</strong> To the extent the law allows, we are not liable for loss caused by the limits described above. Nothing here limits liability for our own intent or negligence, or your statutory rights.</li>
                <li><strong class="text-ink-900">App stores.</strong> Apple and Google are not parties to this agreement. We, not they, are responsible for the app, its maintenance and support, and any claims about it. Your use must follow the Usage Rules in the Apple Media Services Terms. Apple and its subsidiaries are third-party beneficiaries and may enforce this agreement.</li>
                <li><strong class="text-ink-900">Law and contact.</strong> Governed by the laws of the Republic of Korea. SaveMe, business registration no. 852-08-02915, gwamb119@gmail.com. Effective December 21, 2026.</li>
            </ul>
        </section>
    </article>
</x-layouts.app>
