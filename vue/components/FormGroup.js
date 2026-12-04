window.FormGroup = {
    props: {
        groupId: { type: String, default: "" },
        groupClass: { type: String, default: "w3-col s12 m6 w3-margin-bottom" }
    },
    template: `
        <div :id="groupId || null" :class="groupClass">
            <slot></slot>
        </div>
    `
};