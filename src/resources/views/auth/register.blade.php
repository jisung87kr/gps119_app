{{-- 회원가입 — 로그인과 같은 인증 껍데기. 일반 사용자는 연락처로 가입한다. --}}
<x-layouts.app title="GPS119 - 회원가입" bare>
    <x-ui.auth-shell subtitle="구조 요청을 위해 연락처를 등록해 주세요">
        <form class="space-y-4" action="{{ route('register') }}" method="POST">
            @csrf

            <x-ui.field label="연락처" for="phone" name="phone"
                        hint="구조대가 직접 전화하는 번호입니다.">
                <x-ui.input id="phone" name="phone" type="tel" autocomplete="tel" required autofocus
                            value="{{ old('phone') }}" placeholder="010-1234-5678"
                            :error="$errors->has('phone')" />
            </x-ui.field>

            <x-ui.field label="비밀번호" for="password" name="password">
                <x-ui.input id="password" name="password" type="password" autocomplete="new-password" required
                            placeholder="••••••••" :error="$errors->has('password')" />
            </x-ui.field>

            <x-ui.field label="비밀번호 확인" for="password_confirmation" name="password_confirmation">
                <x-ui.input id="password_confirmation" name="password_confirmation" type="password"
                            autocomplete="new-password" required placeholder="••••••••"
                            :error="$errors->has('password_confirmation')" />
            </x-ui.field>

            {{--
                🔴 **위치기반서비스 약관은 개인정보처리방침과 «분리»해서 받는다.**
                   위치정보법은 개인위치정보 수집에 별도 동의를 요구한다 — 한 체크박스로
                   묶으면 동의를 받은 것으로 보지 않는다.
                🔑 링크는 «새 탭»으로 연다. 폼을 떠나면 입력이 날아가서, 사용자는
                   결국 안 읽고 체크한다.
            --}}
            <fieldset class="!mt-6 space-y-3 rounded-2xl border border-ink-200 p-4">
                <legend class="px-1 text-sm font-bold text-ink-900">약관 동의</legend>

                @foreach (\App\Enums\ConsentType::required() as $consent)
                    <label class="flex items-start gap-3 text-sm leading-relaxed text-ink-600">
                        <input type="checkbox" name="consents[]" value="{{ $consent->value }}" required
                               @checked(in_array($consent->value, old('consents', []), true))
                               class="mt-0.5 h-5 w-5 shrink-0 rounded border-ink-300 text-brand-600 focus:ring-brand-200">
                        <span>
                            <span class="font-bold text-ink-900">[필수]</span>
                            <a href="{{ route($consent->routeName()) }}" target="_blank" rel="noopener"
                               class="font-bold text-brand-600 underline underline-offset-2">{{ $consent->label() }}</a>에
                            동의합니다.
                        </span>
                    </label>
                @endforeach

                @error('consents')
                    <p class="text-sm font-bold text-danger-600">{{ $message }}</p>
                @enderror
            </fieldset>

            {{-- EULA (심사 5.1.5). 동의 기록 대상이 아니라 고지다 — legal/terms.blade.php 주석 참고. --}}
            <p class="text-sm leading-relaxed text-ink-500">
                가입하면
                <a href="{{ route('legal.terms') }}" target="_blank" rel="noopener"
                   class="font-bold text-brand-600 underline underline-offset-2">서비스 이용약관</a>에
                동의하게 됩니다. GPS119는 국가 119 신고를 대체하지 않습니다.
            </p>

            <x-ui.button type="submit" size="xl" class="!mt-6">회원가입</x-ui.button>
        </form>

        <div class="my-7 flex items-center gap-3">
            <span class="h-px flex-1 bg-ink-100"></span>
            <span class="text-sm font-medium text-ink-400">간편 가입</span>
            <span class="h-px flex-1 bg-ink-100"></span>
        </div>

        {{-- 네이버 브랜드 컬러는 고정값이라 팔레트를 따르지 않는다 --}}
        <a href="{{ route('login.social', 'naver') }}"
           class="flex w-full items-center justify-center gap-2 rounded-2xl bg-[#03C75A] py-4 text-base font-extrabold text-white active:brightness-95">
            <span class="flex h-5 w-5 items-center justify-center rounded-sm bg-white text-xs font-extrabold text-[#03C75A]">N</span>
            네이버로 시작
        </a>

        {{-- Sign in with Apple — iOS 앱(플러그인이 든 빌드)에서만 JS 가 보이게 한다 (심사 4.8).
             Apple 휴먼 인터페이스 지침: 검정 바탕·흰 로고, 다른 로그인 버튼과 같은 크기 이상. --}}
        <button type="button" data-apple-signin hidden
                class="mt-3 flex w-full items-center justify-center gap-2 rounded-2xl bg-black py-4 text-base font-extrabold text-white active:brightness-90 disabled:opacity-60">
            <svg aria-hidden="true" class="h-5 w-5" viewBox="0 0 814 1000" fill="currentColor"><path d="M788 341c-6 4-108 62-108 190 0 149 131 201 135 203-1 3-21 72-69 142-43 62-88 124-156 124s-86-40-164-40c-77 0-104 41-167 41s-106-57-156-127C45 791 0 666 0 548c0-191 124-292 246-292 65 0 119 43 160 43 39 0 100-45 174-45 28 0 129 3 196 99zM558 159c31-37 53-88 53-139 0-7-1-14-2-20-50 2-110 34-146 76-28 32-55 83-55 135 0 8 1 16 2 18 3 1 9 2 14 2 45 0 102-30 134-72z"/></svg>
            Apple로 계속하기
        </button>

        <p class="mt-8 text-center text-base text-ink-500">
            이미 계정이 있으신가요?
            <a href="{{ route('login') }}" class="font-extrabold text-brand-600 underline underline-offset-2">로그인하기</a>
        </p>
    </x-ui.auth-shell>
</x-layouts.app>
