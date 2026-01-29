import Toast from "fadgram-ui/js/toast";
window.Toast = Toast;
let toastListener = null;
document.addEventListener("livewire:init", () => {
    if (!toastListener) {
        toastListener = Livewire.on("toast", (event) => {
            const data = event[0];
            Toast.make(data.message, data.options);
        });
    }
});