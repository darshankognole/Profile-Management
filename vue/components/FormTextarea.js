window.FormTextarea = {
    props: {
        textareaId: { type: String, required: true },
        textareaName: { type: String, required: true },
        textareaValue: { type: String, default: "" },
        textareaPlaceholder: { type: String, default: "" },
        rows: { type: [String, Number], default: 3 },
        textareaClass: { type: String, default: "w3-input w3-border w3-round-large" },
        textareaAttributes: { type: Object, default: () => ({}) }
    },
    template: `
        <div>
            <textarea
                :id="textareaId"
                :name="textareaName"
                :value="textareaValue"
                :placeholder="textareaPlaceholder"
                :rows="rows"
                :class="textareaClass"
                :aria-describedby="textareaId + '-err'"
                v-bind="textareaAttributes"
            ></textarea>
            <div :id="textareaId + '-err'" class="w3-text-red w3-small w3-hide" aria-live="polite"></div>
        </div>
    `
};