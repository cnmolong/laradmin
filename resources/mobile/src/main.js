import { createSSRApp } from "vue"
import App from "./App.vue"

import sent from "./sent.js"

export function createApp() {
	const app = createSSRApp(App)
	app.use(sent)
	return { app }
}
