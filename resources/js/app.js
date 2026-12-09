//

// import { XenditComponents } from 'xendit-components-web';

// const paymentElement = document.querySelector('#xendit-payment');

// if (paymentElement) {
//     const componentsSdkKey = paymentElement.dataset.sdkKey;

//     const components = new XenditComponents({
//         componentsSdkKey: componentsSdkKey,
//     });

//     const picker = components.createChannelPickerComponent();

//     const pickerContainer = document.querySelector('#xendit-channel-picker');
//     const payButton = document.querySelector('#pay-button');
//     const paymentMessage = document.querySelector('#payment-message');

//     pickerContainer.replaceChildren(picker);

//     components.addEventListener('submission-ready', () => {
//         payButton.disabled = false;
//     });

//     components.addEventListener('submission-not-ready', () => {
//         payButton.disabled = true;
//     });

//     payButton.addEventListener('click', () => {
//         payButton.disabled = true;
//         paymentMessage.textContent = 'Sedang memproses pembayaran...';

//         components.submit();
//     });

//     components.addEventListener('session-complete', () => {
//         paymentMessage.textContent = 'Pembayaran telah diproses. Sedang menunggu konfirmasi sistem.';
//     });

//     components.addEventListener('session-expired-or-canceled', () => {
//         paymentMessage.textContent = 'Sesi pembayaran berakhir atau dibatalkan.';
//         payButton.disabled = true;
//     });
// }
