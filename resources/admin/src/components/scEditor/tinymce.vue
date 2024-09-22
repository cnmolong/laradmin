<template>
<div>
	<editor v-model="content" api-key="no-api-key" :init="init" ></editor>
</div>
</template>

<script>
import Editor from '@tinymce/tinymce-vue'
export default {
	components: {
		Editor
	},
	data(){
		return {
			content: '<p>Hello, World!</p>',
			init: {
				height: 500,
				menubar: false,
				plugins: [
					'advlist autolink lists link image charmap print preview anchor',
					'searchreplace visualblocks code fullscreen',
					'insertdatetime media table paste code help wordcount'
				],
				toolbar:
					'undo redo | formatselect | bold italic backcolor | \
					alignleft aligncenter alignright alignjustify '
			}
		}
	},
	mounted(){
	},
	methods:{
	}
}
</script>

<style scoped>
</style>
