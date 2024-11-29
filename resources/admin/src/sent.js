import config from "./config"
import api from './api'
import tool from './utils/tool'
import http from "./utils/request"
import { permission, rolePermission } from './utils/permission'

import sTool from '@/components/sTool'
import sTable from '@/components/sTable'
import sForm from '@/components/sForm'
import sKeylist from '@/components/sKeylist'
import sSelect from '@/components/sSelect'
import sSelectTree from '@/components/sSelectTree'
import sIconSelect from '@/components/sIconSelect'
import sUpload from '@/components/sUpload'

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

		app.component('s-tool', sTool)
		app.component('s-table', sTable)
		app.component('s-form', sForm)
		app.component('s-keylist', sKeylist)
		app.component('s-select', sSelect)
		app.component('s-select-tree', sSelectTree)
		app.component('s-icon-select', sIconSelect)
		app.component('s-upload', sUpload)

		for(let icon in AIcons){
			app.component(`AIcon${icon}`,AIcons[icon])
		}
	}
}
