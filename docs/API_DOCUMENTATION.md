# LarAdmin API 接口文档

> 版本：v1.0.0  
> 更新时间：2025-01-31

---

## 目录

- [通用说明](#通用说明)
- [认证模块](#认证模块)
- [系统模块](#系统模块)

---

## 通用说明

### 请求格式

所有API请求均使用JSON格式，Header需包含：

```http
Content-Type: application/json
Authorization: Bearer {token}
```

### 响应格式

```json
{
  "code": 1,
  "message": "success",
  "data": {}
}
```

### 分页参数

| 参数名 | 类型 | 必填 | 默认值 | 说明 |
|--------|------|------|--------|------|
| page | int | 否 | 1 | 页码 |
| limit | int | 否 | 20 | 每页数量 |

### 状态码

| code | 说明 |
|------|------|
| 1 | 成功 |
| 0 | 失败 |
| 401 | 未授权 |
| 403 | 禁止访问 |
| 404 | 资源不存在 |
| 422 | 验证失败 |
| 500 | 服务器错误 |

---

## 认证模块

### 1. 用户认证

#### 1.1 用户登录

**接口地址**：`POST /admin/auth/login`

**请求参数**：

```json
{
  "username": "admin",
  "password": "123456",
  "captcha": "abc123"
}
```

**响应数据**：

```json
{
  "code": 200,
  "message": "登录成功",
  "data": {
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "refresh_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "expire_in": 7200
  }
}
```

#### 1.2 获取当前用户信息

**接口地址**：`GET /admin/auth/user`

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "id": 1,
    "username": "admin",
    "nickname": "管理员",
    "avatar": "/uploads/avatar/1.jpg",
    "email": "admin@example.com",
    "roles": ["admin"]
  }
}
```

#### 1.3 退出登录

**接口地址**：`POST /admin/auth/logout`

**响应数据**：

```json
{
  "code": 200,
  "message": "退出成功",
  "data": null
}
```

#### 1.4 刷新Token

**接口地址**：`POST /admin/auth/refresh`

**请求参数**：

```json
{
  "refresh_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9..."
}
```

---

### 2. 用户管理

#### 2.1 获取用户列表

**接口地址**：`GET /admin/auth/users/index`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| keyword | string | 否 | 搜索关键词 |
| role_id | int | 否 | 角色ID |
| department_id | int | 否 | 部门ID |
| status | int | 否 | 状态：0-禁用，1-启用 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "list": [
      {
        "id": 1,
        "username": "admin",
        "nickname": "管理员",
        "avatar": "/uploads/avatar/1.jpg",
        "email": "admin@example.com",
        "phone": "13800138000",
        "role_name": "超级管理员",
        "department_name": "技术部",
        "status": 1,
        "created_at": "2024-01-01 10:00:00"
      }
    ],
    "total": 100,
    "page": 1,
    "limit": 20
  }
}
```

#### 2.2 获取用户详情

**接口地址**：`GET /admin/auth/users/detail`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 用户ID |

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "id": 1,
    "username": "admin",
    "nickname": "管理员",
    "avatar": "/uploads/avatar/1.jpg",
    "email": "admin@example.com",
    "phone": "13800138000",
    "role_id": 1,
    "role_name": "超级管理员",
    "department_id": 1,
    "department_name": "技术部",
    "status": 1,
    "created_at": "2024-01-01 10:00:00"
  }
}
```

#### 2.3 创建用户

**接口地址**：`POST /admin/auth/users/add`

**请求参数**：

```json
{
  "username": "test",
  "password": "123456",
  "nickname": "测试用户",
  "email": "test@example.com",
  "phone": "13900139000",
  "role_id": 2,
  "department_id": 1,
  "status": 1
}
```

#### 2.4 更新用户

**接口地址**：`PUT /admin/auth/users/edit`

**请求参数**：

```json
{
  "id": 2,
  "username": "test",
  "nickname": "测试用户",
  "email": "test@example.com",
  "phone": "13900139000",
  "role_id": 2,
  "department_id": 1,
  "status": 1
}
```

#### 2.5 删除用户

**接口地址**：`DELETE /admin/auth/users/delete`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 用户ID |

#### 2.6 批量删除用户

**接口地址**：`POST /admin/auth/users/batchDelete`

**请求参数**：

```json
{
  "ids": [2, 3, 4]
}
```

#### 2.7 修改密码

**接口地址**：`PUT /admin/auth/users/passwd`

**请求参数**：

```json
{
  "id": 2,
  "password": "newpassword"
}
```

#### 2.8 分配角色

**接口地址**：`PUT /admin/auth/users/uprole`

**请求参数**：

```json
{
  "id": 2,
  "role_id": 3
}
```

#### 2.9 批量更新用户状态

**接口地址**：`PUT /admin/auth/users/batchUpdateStatus`

**请求参数**：

```json
{
  "ids": [2, 3, 4],
  "status": 1
}
```

---

### 3. 角色管理

#### 3.1 获取角色列表

**接口地址**：`GET /admin/auth/role/index`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| title | string | 否 | 角色名称 |
| status | int | 否 | 状态 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

#### 3.2 获取角色详情

**接口地址**：`GET /admin/auth/role/detail`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 角色ID |

#### 3.3 创建角色

**接口地址**：`POST /admin/auth/role/add`

**请求参数**：

```json
{
  "title": "编辑",
  "name": "editor",
  "remark": "内容编辑角色",
  "status": 1,
  "sort": 10
}
```

#### 3.4 更新角色

**接口地址**：`PUT /admin/auth/role/edit`

**请求参数**：

```json
{
  "id": 2,
  "title": "编辑",
  "name": "editor",
  "remark": "内容编辑角色",
  "status": 1,
  "sort": 10
}
```

#### 3.5 删除角色

**接口地址**：`DELETE /admin/auth/role/delete`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 角色ID |

#### 3.6 批量删除角色

**接口地址**：`POST /admin/auth/role/batchDelete`

**请求参数**：

```json
{
  "ids": [2, 3, 4]
}
```

#### 3.7 分配权限

**接口地址**：`PUT /admin/auth/role/auth`

**请求参数**：

```json
{
  "id": 2,
  "menu_ids": [1, 2, 3, 5, 6, 10]
}
```

---

### 4. 权限节点

#### 4.1 获取权限节点列表

**接口地址**：`GET /admin/auth/menu/index`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| title | string | 否 | 节点名称 |
| type | int | 否 | 类型：0-目录，1-菜单，2-按钮 |
| status | int | 否 | 状态 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

#### 4.2 获取权限节点树

**接口地址**：`GET /admin/auth/menu/tree`

#### 4.3 获取我的权限节点

**接口地址**：`GET /admin/auth/menu/my`

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "list": [
      {
        "id": 1,
        "title": "系统管理",
        "path": "/system",
        "icon": "setting",
        "children": []
      }
    ],
    "permissions": [
      "system.config.add",
      "system.user.edit"
    ]
  }
}
```

#### 4.4 创建权限节点

**接口地址**：`POST /admin/auth/menu/add`

**请求参数**：

```json
{
  "title": "用户管理",
  "name": "system.user",
  "path": "/system/user",
  "icon": "user",
  "type": 1,
  "parent_id": 0,
  "sort": 10,
  "status": 1
}
```

#### 4.5 更新权限节点

**接口地址**：`PUT /admin/auth/menu/edit`

**请求参数**：

```json
{
  "id": 10,
  "title": "用户管理",
  "name": "system.user",
  "path": "/system/user",
  "icon": "user",
  "type": 1,
  "parent_id": 0,
  "sort": 10,
  "status": 1
}
```

#### 4.6 删除权限节点

**接口地址**：`DELETE /admin/auth/menu/delete`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 节点ID |

#### 4.7 批量删除权限节点

**接口地址**：`POST /admin/auth/menu/batchDelete`

**请求参数**：

```json
{
  "ids": [10, 11, 12]
}
```

---

### 5. 部门管理

#### 5.1 获取部门列表

**接口地址**：`GET /admin/auth/department/index`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| title | string | 否 | 部门名称 |
| status | int | 否 | 状态 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

#### 5.2 获取部门树

**接口地址**：`GET /admin/auth/department/tree`

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {
      "id": 1,
      "title": "总公司",
      "parent_id": 0,
      "sort": 10,
      "children": [
        {
          "id": 2,
          "title": "技术部",
          "parent_id": 1,
          "sort": 10,
          "children": []
        }
      ]
    }
  ]
}
```

#### 5.3 创建部门

**接口地址**：`POST /admin/auth/department/add`

**请求参数**：

```json
{
  "title": "技术部",
  "parent_id": 1,
  "leader_id": 10,
  "phone": "010-12345678",
  "sort": 10,
  "status": 1
}
```

#### 5.4 更新部门

**接口地址**：`PUT /admin/auth/department/edit`

**请求参数**：

```json
{
  "id": 2,
  "title": "技术部",
  "parent_id": 1,
  "leader_id": 10,
  "phone": "010-12345678",
  "sort": 10,
  "status": 1
}
```

#### 5.5 删除部门

**接口地址**：`DELETE /admin/auth/department/delete`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 部门ID |

#### 5.6 批量删除部门

**接口地址**：`POST /admin/auth/department/batchDelete`

**请求参数**：

```json
{
  "ids": [2, 3, 4]
}
```

---

## 系统模块

### 6. 系统配置

#### 6.1 获取配置列表

**接口地址**：`GET /admin/system/setting/index`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| group_name | string | 否 | 分组名称 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

#### 6.2 获取配置详情

**接口地址**：`GET /admin/system/setting/detail`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 配置ID |

#### 6.3 创建配置

**接口地址**：`POST /admin/system/setting/add`

**请求参数**：

```json
{
  "title": "网站名称",
  "name": "site_name",
  "type": "text",
  "values": "LarAdmin",
  "group": "basic",
  "remark": "网站名称配置",
  "sort": 10,
  "option": ""
}
```

#### 6.4 更新配置

**接口地址**：`PUT /admin/system/setting/edit`

**请求参数**：

```json
{
  "id": 1,
  "title": "网站名称",
  "name": "site_name",
  "type": "text",
  "values": "LarAdmin",
  "group": "basic",
  "remark": "网站名称配置",
  "sort": 10,
  "option": ""
}
```

#### 6.5 保存设置

**接口地址**：`PUT /admin/system/setting/save`

**请求参数**：

```json
{
  "site_name": "LarAdmin",
  "site_logo": "/uploads/logo.png",
  "site_copyright": "© 2024 LarAdmin"
}
```

#### 6.6 删除配置

**接口地址**：`DELETE /admin/system/setting/delete`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 配置ID |

#### 6.7 批量删除配置

**接口地址**：`DELETE /admin/system/setting/batchDelete`

**请求参数**：

```json
{
  "ids": [1, 2, 3]
}
```

#### 6.8 获取配置分组

**接口地址**：`GET /admin/system/setting/groups`

#### 6.9 获取配置类型

**接口地址**：`GET /admin/system/setting/types`

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {"value": "text", "label": "文本"},
    {"value": "textarea", "label": "多行文本"},
    {"value": "number", "label": "数字"},
    {"value": "select", "label": "下拉选择"},
    {"value": "radio", "label": "单选"},
    {"value": "checkbox", "label": "多选"},
    {"value": "switch", "label": "开关"},
    {"value": "image", "label": "图片"},
    {"value": "file", "label": "文件"},
    {"value": "editor", "label": "富文本编辑器"}
  ]
}
```

#### 6.10 批量更新排序

**接口地址**：`PUT /admin/system/setting/batchSort`

**请求参数**：

```json
{
  "list": [
    {"id": 1, "sort": 1},
    {"id": 2, "sort": 2}
  ]
}
```

---

### 7. 系统日志

#### 7.1 获取日志列表

**接口地址**：`GET /admin/system/log/index`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| keyword | string | 否 | 搜索关键词 |
| user_id | int | 否 | 用户ID |
| type | string | 否 | 日志类型 |
| start_date | date | 否 | 开始日期 |
| end_date | date | 否 | 结束日期 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

#### 7.2 获取我的日志

**接口地址**：`GET /admin/system/log/my`

#### 7.3 获取日志详情

**接口地址**：`GET /admin/system/log/detail`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 日志ID |

#### 7.4 清理旧日志

**接口地址**：`POST /admin/system/log/clear`

**请求参数**：

| 参数名 | 类型 | 必填 | 默认值 | 说明 |
|--------|------|------|--------|------|
| days | int | 否 | 30 | 保留天数 |

#### 7.5 删除日志

**接口地址**：`DELETE /admin/system/log/delete`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 日志ID |
| ids | array | 否 | 日志ID列表（批量删除） |

#### 7.6 日志统计

**接口地址**：`GET /admin/system/log/statistics`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| start_date | date | 否 | 开始日期 |
| end_date | date | 否 | 结束日期 |

#### 7.7 日志趋势分析

**接口地址**：`GET /admin/system/log/trend`

**请求参数**：

| 参数名 | 类型 | 必填 | 默认值 | 说明 |
|--------|------|------|--------|------|
| days | int | 否 | 7 | 统计天数 |

#### 7.8 日志热力图

**接口地址**：`GET /admin/system/log/heatmap`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| start_date | date | 否 | 开始日期 |
| end_date | date | 否 | 结束日期 |

#### 7.9 请求方法统计

**接口地址**：`GET /admin/system/log/methods`

#### 7.10 导出日志

**接口地址**：`GET /admin/system/log/export`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| ids | array | 否 | 日志ID列表 |

---

### 8. 字典管理

#### 8.1 获取所有字典

**接口地址**：`GET /admin/system/dict/all`

#### 8.2 获取字典列表

**接口地址**：`GET /admin/system/dict/lists`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| title | string | 否 | 字典名称 |
| group_name | string | 否 | 分组名称 |
| group_id | int | 否 | 分组ID |
| status | int | 否 | 状态 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

#### 8.3 获取字典分组

**接口地址**：`GET /admin/system/dict/category`

#### 8.4 获取字典树

**接口地址**：`GET /admin/system/dict/tree`

#### 8.5 创建字典

**接口地址**：`POST /admin/system/dict/add`

**请求参数**：

```json
{
  "group_id": 1,
  "title": "男",
  "name": "male",
  "value": "1",
  "sort": 10,
  "status": 1
}
```

#### 8.6 更新字典

**接口地址**：`PUT /admin/system/dict/edit`

**请求参数**：

```json
{
  "id": 1,
  "group_id": 1,
  "title": "男",
  "name": "male",
  "value": "1",
  "sort": 10,
  "status": 1
}
```

#### 8.7 删除字典

**接口地址**：`DELETE /admin/system/dict/delete`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 字典ID |

#### 8.8 创建字典分组

**接口地址**：`POST /admin/system/dict/addcate`

**请求参数**：

```json
{
  "title": "性别",
  "name": "gender",
  "sort": 10,
  "status": 1
}
```

#### 8.9 更新字典分组

**接口地址**：`PUT /admin/system/dict/editcate`

#### 8.10 删除字典分组

**接口地址**：`DELETE /admin/system/dict/deletecate`

#### 8.11 字典统计

**接口地址**：`GET /admin/system/dict/statistics`

#### 8.12 批量更新字典状态

**接口地址**：`PUT /admin/system/dict/batchUpdateStatus`

---

### 9. 地区管理

#### 9.1 获取地区列表

**接口地址**：`GET /admin/system/area/index`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| title | string | 否 | 地区名称 |
| parent_id | int | 否 | 父级ID |
| status | int | 否 | 状态 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

#### 9.2 获取地区树

**接口地址**：`GET /admin/system/area/tree`

**请求参数**：

| 参数名 | 类型 | 必填 | 默认值 | 说明 |
|--------|------|------|--------|------|
| parent_id | int | 否 | 0 | 父级ID |

#### 9.3 获取子地区

**接口地址**：`GET /admin/system/area/children`

**请求参数**：

| 参数名 | 类型 | 必填 | 默认值 | 说明 |
|--------|------|------|--------|------|
| parent_id | int | 否 | 0 | 父级ID |

#### 9.4 获取地区详情

**接口地址**：`GET /admin/system/area/detail`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 地区ID |

#### 9.5 创建地区

**接口地址**：`POST /admin/system/area/add`

**请求参数**：

```json
{
  "title": "北京市",
  "code": "110000",
  "parent_id": 0,
  "level": 1,
  "sort": 10,
  "status": 1
}
```

#### 9.6 更新地区

**接口地址**：`PUT /admin/system/area/edit`

#### 9.7 删除地区

**接口地址**：`DELETE /admin/system/area/delete`

#### 9.8 获取地区路径

**接口地址**：`GET /admin/system/area/path`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 地区ID |

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {"id": 0, "title": "中国"},
    {"id": 1, "title": "北京市"},
    {"id": 2, "title": "朝阳区"}
  ]
}
```

#### 9.9 地区统计

**接口地址**：`GET /admin/system/area/statistics`

#### 9.10 批量更新地区状态

**接口地址**：`PUT /admin/system/area/batchUpdateStatus`

---

### 10. 客户端管理

#### 10.1 获取客户端列表

**接口地址**：`GET /admin/system/client/index`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| title | string | 否 | 客户端名称 |
| app_id | string | 否 | 应用ID |
| status | int | 否 | 状态 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

#### 10.2 获取客户端详情

**接口地址**：`GET /admin/system/client/detail`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 客户端ID |

#### 10.3 创建客户端

**接口地址**：`POST /admin/system/client/add`

**请求参数**：

```json
{
  "title": "移动端APP",
  "app_id": "app_ios_v1",
  "app_secret": "",
  "redirect_url": "https://app.example.com/callback",
  "status": 1
}
```

#### 10.4 更新客户端

**接口地址**：`PUT /admin/system/client/edit`

#### 10.5 删除客户端

**接口地址**：`DELETE /admin/system/client/delete`

#### 10.6 重置密钥

**接口地址**：`PUT /admin/system/client/resetSecret`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 客户端ID |

#### 10.7 重置凭证

**接口地址**：`PUT /admin/system/client/resetCredentials`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 客户端ID |

#### 10.8 激活客户端

**接口地址**：`PUT /admin/system/client/activate`

**请求参数**：

```json
{
  "ids": [1, 2, 3]
}
```

#### 10.9 停用客户端

**接口地址**：`PUT /admin/system/client/deactivate`

#### 10.10 客户端统计

**接口地址**：`GET /admin/system/client/statistics`

---

### 11. 定时任务

#### 11.1 获取任务列表

**接口地址**：`GET /admin/system/crontab/index`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| title | string | 否 | 任务标题 |
| type | string | 否 | 任务类型 |
| status | int | 否 | 状态 |
| page | int | 否 | 页码 |
| limit | int | 否 | 每页数量 |

#### 11.2 获取任务详情

**接口地址**：`GET /admin/system/crontab/detail`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 任务ID |

#### 11.3 创建定时任务

**接口地址**：`POST /admin/system/crontab/add`

**请求参数**：

```json
{
  "title": "清理日志",
  "name": "clean_logs",
  "type": "command",
  "expression": "0 0 2 * *",
  "content": "php artisan log:clean",
  "remark": "每天凌晨2点清理日志",
  "status": 1
}
```

#### 11.4 更新定时任务

**接口地址**：`PUT /admin/system/crontab/edit`

#### 11.5 删除定时任务

**接口地址**：`DELETE /admin/system/crontab/delete`

#### 11.6 批量删除定时任务

**接口地址**：`DELETE /admin/system/crontab/batchDelete`

**请求参数**：

```json
{
  "ids": [1, 2, 3]
}
```

#### 11.7 更新任务状态

**接口地址**：`PUT /admin/system/crontab/reload`

**请求参数**：

```json
{
  "id": 1,
  "status": 1
}
```

#### 11.8 执行任务

**接口地址**：`PUT /admin/system/crontab/execute`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| id | int | 是 | 任务ID |

#### 11.9 解析Cron表达式

**接口地址**：`GET /admin/system/crontab/parseExpression`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| expression | string | 是 | Cron表达式 |

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "description": "每天凌晨2点执行"
  }
}
```

#### 11.10 任务类型

**接口地址**：`GET /admin/system/crontab/types`

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": [
    {"value": "command", "label": "命令"},
    {"value": "job", "label": "任务类"},
    {"value": "url", "label": "URL请求"}
  ]
}
```

#### 11.11 批量更新任务状态

**接口地址**：`PUT /admin/system/crontab/batchUpdateStatus`

#### 11.12 任务统计

**接口地址**：`GET /admin/system/crontab/statistics`

---

### 12. 系统信息

#### 12.1 获取系统版本

**接口地址**：`GET /admin/system/index/version`

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "version": "v1.0.0",
    "laravel": "11.0.0",
    "php": "8.2.0"
  }
}
```

#### 12.2 获取系统信息

**接口地址**：`GET /admin/system/index/info`

**响应数据**：

```json
{
  "code": 200,
  "message": "success",
  "data": {
    "os": "Windows",
    "server": "Nginx",
    "database": "MySQL 8.0",
    "php_version": "8.2.0",
    "memory_limit": "256M",
    "upload_max": "50M"
  }
}
```

#### 12.3 清除缓存

**接口地址**：`POST /admin/system/index/clearcache`

**请求参数**：

```json
{
  "types": ["config", "cache", "route", "view"]
}
```

---

### 13. 文件管理

#### 13.1 上传文件

**接口地址**：`POST /admin/system/file/upload`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| file | file | 是 | 文件对象 |
| type | string | 否 | 类型 |
| path | string | 否 | 上传路径 |

#### 13.2 获取文件菜单

**接口地址**：`GET /admin/system/file/menu`

#### 13.3 获取文件列表

**接口地址**：`GET /admin/system/file/list`

**请求参数**：

| 参数名 | 类型 | 必填 | 说明 |
|--------|------|------|------|
| path | string | 否 | 文件路径 |

#### 13.4 删除文件

**接口地址**：`POST /admin/system/file/delete`

**请求参数**：

```json
{
  "paths": ["/uploads/image.jpg", "/uploads/file.pdf"]
}
```

---

## 错误码说明

| 错误码 | 说明 |
|--------|------|
| 1001 | 用户名或密码错误 |
| 1002 | Token已过期 |
| 1003 | Token无效 |
| 1004 | 权限不足 |
| 1005 | 资源已存在 |
| 1006 | 资源不存在 |
| 1007 | 参数验证失败 |
| 1008 | 服务器内部错误 |

---

## 更新日志

| 版本 | 日期 | 更新内容 |
|------|------|----------|
| v1.0.0 | 2025-01-31 | 初始版本，完成Auth和System模块所有接口 |

---

## 联系方式

- 官网：http://www.tensent.cn
- 邮箱：molong@tensent.cn
- GitHub：https://github.com/tensent/laradmin
