const CALENDAR_CONFIG = {
    apiKey: 'AIzaSyBF4iKOty4llOBQNjjUzSGOtpwrmG02usk', // Google Calendar API キー
    calendarIds: {
        '阿部コーチ': 'chimutsugu@mntkk.biz'
        // 複数のコーチがいる場合はここに追加
        // 'コーチB': 'coach-b@example.com',
    },
    defaultCoach: '阿部コーチ',
    gasEndpointUrl: 'https://script.google.com/macros/s/AKfycbwfgMKuFBiRpjza_QYMWDCWhFBunFHvhBN9jFE9VVIvo8yhFYqUoLL8iHJowHCtHjoMHA/exec' // Google Apps ScriptのWeb App URLをここに設定
};