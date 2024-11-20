import config from "./config"
import api from './api'
import tool from './utils/tool'
import http from "./utils/request"
import { permission, rolePermission } from './utils/permission'

import sentTool from '@/components/sentTool'
import sentTable from '@/components/sentTable'
import sentForm from '@/components/sentForm'
import sentSelect from '@/components/sentSelect'
import sentSelectTree from '@/components/sentSelectTree'
import sentIconSelect from '@/components/sentIconSelect'
import sentUpload from '@/components/sentUpload'

import * as AIcons from '@ant-design/icons-vue';


export default {
	install(app){
		//挂载全局对象
		app.config.globalProperties.$CONFIG = config;
		app.config.globalProperties.$TOOL = tool;
		app.config.globalProperties.$HTTP = http;
		app.config.globalProperties.$API = api;
		app.config.globalProperties.$AUTH = permission;
		app.config.globalProperties.$ROLE = rolePermission;

		app.component('sent-tool', sentTool)
		app.component('sent-table', sentTable)
		app.component('sent-form', sentForm)
		app.component('sent-select', sentSelect)
		app.component('sent-select-tree', sentSelectTree)
		app.component('sent-icon-select', sentIconSelect)
		app.component('sent-upload', sentUpload)

		for(let icon in AIcons){
			app.component(`AIcon${icon}`,AIcons[icon])
		}
	}
}
