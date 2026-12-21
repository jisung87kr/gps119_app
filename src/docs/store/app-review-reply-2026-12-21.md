# App Review 회신 초안 — 5.1.5 · 5.1.1(ix) (2026-12-21)

2026-10-15 3차 반려(빌드 6)에 대한 회신. 2026-12-21 콘솔에서 원문을 확인했고 그 뒤 새 메시지는 없다.
**아직 보내지 않았다.**

## Apple 이 요구한 것

| 조항 | 요구 | 상태 |
|---|---|---|
| 5.1.5 | EULA + 제공 서비스에 대한 면책 | `/terms` 구현. **배포 전** |
| 5.1.5 | 구조 인력이 위치를 받고 식별한다는 증거 | 아래 녹화 필요 |
| 5.1.1(ix) | **조직으로 등록된** 개발자 계정으로 제출 | 미해결. 원문에 「허가 서류로는 해결할 수 없다」고 명시. 새 조직 계정 등록 또는 기존 개인 계정의 조직 전환 |

## 보내기 전 순서

1. `/terms` 운영 배포 → `https://gps119.co.kr/terms` 200 확인
2. 심사용 행사 연장 — 기록상 종료일이 2026-10-08 이라 이미 지났다. 운영에서 `review:demo --days=60`
3. 증거 녹화: 참가자 폰에서 구조요청 → 상황실 지도에 같은 지점의 마커 → 구급대원 배정 → 구급대원 폰에 주소·길안내 → 도착.
   **두 화면이 한 영상에 같이 보이게** 찍는다. 데모 계정만 쓴다. 10MB 이하
4. App Store Connect → 앱 정보 → 사용권 계약에 `/terms` 내용을 맞춤 EULA 로 등록, 앱 설명 끝에 약관 URL 추가
5. 계정 소유자가 갱신된 Apple Developer Program 사용권 계약에 동의 (2026-12-21 콘솔 상단 경고 — 동의 전에는 제출 불가)
6. 아래 회신

⚠️ 2026-09-08 회신의 «it links directly to calling 119» 는 참가자 신고 화면과 맞지 않는다. 그 화면의 「긴급전화」는
행사 연락처(기본 `010-4794-0119`)로 걸리고, `tel:119` 는 구급대 차단 화면에만 있었다(이제 `/terms` 에도 있다).
App Review Notes 에 같은 문장이 남아 있으면 고친다.

## 회신 본문

```
Thank you for the detailed feedback.

GUIDELINE 5.1.5
1) EULA and disclaimer. We added an End User License Agreement covering the specific services
offered: https://gps119.co.kr/terms (English is on the same page). It is linked from the login,
sign-up and profile screens. It states that a GPS119 rescue request is NOT received by Korea's
national 119 service, that GPS119 does not replace 119 or any public emergency service, that we are
not a medical or ambulance provider, and that location and delivery have technical limits.

2) Evidence that responders receive and identify the location. GPS119 does not dispatch public
emergency services. The responders are the event organizer's own control room and medics.
The attached recording [file name] shows, with demo accounts:
  - a participant files a rescue request on an iPhone;
  - the request appears on the control-room map at the participant's coordinates;
  - the control room assigns a medic;
  - the medic's device shows the request address and opens navigation to that point.

GUIDELINE 5.1.1(ix)
We understand the app must be submitted from an account enrolled as an organization.
[조직 계정 방향이 정해지면 그 내용으로 채운다. 정해지기 전에 질문만 보낼 경우:]
The service is operated by SaveMe, a business registered in Korea as a sole proprietorship
(registration no. 852-08-02915). Could you confirm whether any enrollment path is available to a
registered sole proprietorship, or whether a separate legal entity is required?
```
