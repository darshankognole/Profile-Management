window.FormButton = {
    props: {
        buttonId: { type: String, default: "" },
        buttonType: { type: String, default: "button" },
        buttonText: { type: String, default: "Button" },
        buttonClass: { type: String, default: "w3-button w3-blue w3-hover-blue w3-round" },
        buttonAttributes: { type: Object, default: () => ({}) }
    },
    template: `
        <button
            :id="buttonId || null"
            :type="buttonType"
            :class="buttonClass"
            v-bind="buttonAttributes"
        ><slot>{{ buttonText }}</slot></button>
    `
};
