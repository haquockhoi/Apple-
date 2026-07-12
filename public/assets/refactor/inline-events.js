/* Generated: inline DOM event attributes extracted from Blade. */
(function () {
  'use strict';
  if (window.__appleInlineEventsLoaded) return;
  window.__appleInlineEventsLoaded = true;
  const handlers = Object.create(null);
  handlers["dyn_account_confirm_device"] = function (event) {
return accConfirmDevice(this.dataset.iaId);
  };
  handlers["dyn_account_revoke_device"] = function (event) {
return accRevokeDevice(this.dataset.iaId, this.dataset.iaCurrent === 'true');
  };
  handlers["dyn_al_delete"] = function (event) {
return alDelete(this.dataset.iaId);
  };
  handlers["dyn_customer_addr"] = function (event) {
event.stopPropagation(); return openCustomerAddrModal(this.dataset.iaId);
  };
  handlers["dyn_customer_delete"] = function (event) {
event.stopPropagation(); return openDeleteModal(this.dataset.iaFormId, this.dataset.iaLabel);
  };
  handlers["dyn_customer_status_confirm"] = function (event) {
return confirm(this.dataset.iaConfirm);
  };
  handlers["dyn_customer_tab_addr"] = function (event) {
event.stopPropagation(); return switchCustomerDetailTab(this, this.dataset.iaId, 'addr');
  };
  handlers["dyn_customer_tab_debt"] = function (event) {
event.stopPropagation(); return switchCustomerDetailTab(this, this.dataset.iaId, 'debt');
  };
  handlers["dyn_customer_tab_info"] = function (event) {
event.stopPropagation(); return switchCustomerDetailTab(this, this.dataset.iaId, 'info');
  };
  handlers["dyn_customer_toggle"] = function (event) {
return toggleCustomerDetail(this.dataset.iaId);
  };
  handlers["dyn_dd_delete"] = function (event) {
return ddDelete(this.dataset.iaId);
  };
  handlers["dyn_employee_edit"] = function (event) {
event.preventDefault(); event.stopPropagation(); return openEmployeeEditModal(JSON.parse(this.dataset.iaPayload), event);
  };
  handlers["dyn_employee_show_delete"] = function (event) {
return openShowEmployeeDeleteModal(JSON.parse(this.dataset.iaPayload));
  };
  handlers["dyn_employee_show_edit"] = function (event) {
return openShowEmployeeEditModal(JSON.parse(this.dataset.iaPayload));
  };
  handlers["dyn_employee_stop"] = function (event) {
event.preventDefault(); event.stopPropagation(); return openEmployeeStopWorkModal(JSON.parse(this.dataset.iaPayload), event);
  };
  handlers["dyn_employee_tab_debt"] = function (event) {
event.stopPropagation(); return switchEmployeeTab(this.dataset.iaId, 'debt');
  };
  handlers["dyn_employee_tab_info"] = function (event) {
event.stopPropagation(); return switchEmployeeTab(this.dataset.iaId, 'info');
  };
  handlers["dyn_employee_tab_payroll"] = function (event) {
event.stopPropagation(); return switchEmployeeTab(this.dataset.iaId, 'payroll');
  };
  handlers["dyn_employee_tab_salary"] = function (event) {
event.stopPropagation(); return switchEmployeeTab(this.dataset.iaId, 'salary');
  };
  handlers["dyn_employee_tab_schedule"] = function (event) {
event.stopPropagation(); return switchEmployeeTab(this.dataset.iaId, 'schedule');
  };
  handlers["dyn_employee_toggle"] = function (event) {
return toggleEmployeeDetail(this.dataset.iaId);
  };
  handlers["dyn_go_allowances"] = function (event) {
window.location = this.dataset.iaUrl;
  };
  handlers["dyn_go_deductions"] = function (event) {
window.location = this.dataset.iaUrl;
  };
  handlers["dyn_h_delete"] = function (event) {
return hDelete(this.dataset.iaId);
  };
  handlers["dyn_h_set_name"] = function (event) {
document.getElementById('hName').value = this.dataset.iaValue;
  };
  handlers["dyn_payroll_cancel"] = function (event) {
event.stopPropagation(); return psOpenCancel(this.dataset.iaId, this.dataset.iaCode);
  };
  handlers["dyn_payroll_edit"] = function (event) {
event.stopPropagation(); location.href = this.dataset.iaUrl;
  };
  handlers["dyn_payroll_index"] = function (event) {
location.href = this.dataset.iaUrl;
  };
  handlers["dyn_payroll_toggle"] = function (event) {
return psToggleDetail(this.dataset.iaId);
  };
  handlers["dyn_product_delete"] = function (event) {
return openDeleteModal(this.dataset.iaFormId, this.dataset.iaLabel);
  };
  handlers["dyn_product_edit_payload"] = function (event) {
event.stopPropagation(); return openProductEditModal(JSON.parse(this.dataset.iaPayload));
  };
  handlers["dyn_product_tab_card"] = function (event) {
event.stopPropagation(); return switchProductDetailTab(this.dataset.iaId, 'card');
  };
  handlers["dyn_product_tab_description"] = function (event) {
event.stopPropagation(); return switchProductDetailTab(this.dataset.iaId, 'description');
  };
  handlers["dyn_product_tab_info"] = function (event) {
event.stopPropagation(); return switchProductDetailTab(this.dataset.iaId, 'info');
  };
  handlers["dyn_product_tab_stock"] = function (event) {
event.stopPropagation(); return switchProductDetailTab(this.dataset.iaId, 'stock');
  };
  handlers["dyn_product_toggle"] = function (event) {
return toggleProductDetail(this.dataset.iaId);
  };
  handlers["dyn_purchase_delete"] = function (event) {
return openDeleteModal(this.dataset.iaFormId, this.dataset.iaLabel);
  };
  handlers["dyn_purchase_save"] = function (event) {
return savePurchaseDetail(this.dataset.iaId);
  };
  handlers["dyn_purchase_tab_info"] = function (event) {
return switchPdTab(this.dataset.iaId, 'info');
  };
  handlers["dyn_purchase_tab_pay"] = function (event) {
return switchPdTab(this.dataset.iaId, 'pay');
  };
  handlers["dyn_purchase_toggle"] = function (event) {
return togglePurchaseDetail(this.dataset.iaId);
  };
  handlers["dyn_sl_delete"] = function (event) {
return slDelete(this.dataset.iaId);
  };
  handlers["dyn_sl_toggle"] = function (event) {
return slToggle(this.dataset.iaId, this);
  };
  handlers["dyn_supplier_delete"] = function (event) {
event.stopPropagation(); return openSupplierDeleteModal(JSON.parse(this.dataset.iaPayload));
  };
  handlers["dyn_supplier_edit"] = function (event) {
event.stopPropagation(); return openSupplierEditModal(JSON.parse(this.dataset.iaPayload));
  };
  handlers["dyn_supplier_toggle"] = function (event) {
return toggleSupplierDetail(this.dataset.iaId);
  };
  handlers["dyn_tpl_delete"] = function (event) {
return tplDelete(this.dataset.iaId);
  };
  handlers["h_003583dc87b5"] = function (event) {
cmStoreRule()
  };
  handlers["h_0065ec3e531f"] = function (event) {
selectChannelIcon('🏪')
  };
  handlers["h_007a17164772"] = function (event) {
closeChannelModal()
  };
  handlers["h_00fcf3121787"] = function (event) {
tsToggleCalendar()
  };
  handlers["h_01d772a04f92"] = function (event) {
orderDeliveryChoosePreset('this_year', 'Năm nay')
  };
  handlers["h_027587eff315"] = function (event) {
ddOpen()
  };
  handlers["h_038a29e2c88e"] = function (event) {
supplierChoosePreset('last_30_days', '30 ngày qua')
  };
  handlers["h_045b419b52bd"] = function (event) {
tsCloseRangePopover()
  };
  handlers["h_052f78a6450a"] = function (event) {
tsToggleViewMenu()
  };
  handlers["h_06071455c19f"] = function (event) {
saveCustomerGroup()
  };
  handlers["h_06502d180823"] = function (event) {
psSetCycle('monthly', 'Hàng tháng')
  };
  handlers["h_06b405fa63f3"] = function (event) {
psChangePerPage(this.value)
  };
  handlers["h_075e0488b060"] = function (event) {
printProductLabelSheet('a4_12')
  };
  handlers["h_083afc5824b4"] = function (event) {
empShiftAddRow()
  };
  handlers["h_08b0cb52787c"] = function (event) {
empSchedJumpOpen()
  };
  handlers["h_09cdc7f38ff2"] = function (event) {
event.preventDefault(); empShiftToggleList()
  };
  handlers["h_0a4a481cbaa3"] = function (event) {
supplierOpenCustomCalendar(event)
  };
  handlers["h_0a8e0fa191e0"] = function (event) {
hClose()
  };
  handlers["h_0c0797cfcf92"] = function (event) {
closeEmployeeGroupModal()
  };
  handlers["h_0ce82a87eab6"] = function (event) {
printProductLabelSheet('roll_3')
  };
  handlers["h_0e056a9273cd"] = function (event) {
closePreview()
  };
  handlers["h_11a503b36dc7"] = function (event) {
tsApplyRangePopover()
  };
  handlers["h_11aa11db1c48"] = function (event) {
document.getElementById('supplierImportInput').click()
  };
  handlers["h_120a80b40273"] = function (event) {
tsChangeWeek(-7)
  };
  handlers["h_13aa3861f249"] = function (event) {
printProductLabelSheet('roll_2')
  };
  handlers["h_14cb8b5c21d4"] = function (event) {
tplToggle('deduction')
  };
  handlers["h_15d92b77e85f"] = function (event) {
empPayrollClose()
  };
  handlers["h_16216a1fc697"] = function (event) {
cmSubmitImport()
  };
  handlers["h_162cca5b8adc"] = function (event) {
lvSearchInput()
  };
  handlers["h_17ee16aa1179"] = function (event) {
tsPickQuickRange('last_month')
  };
  handlers["h_1856822649c3"] = function (event) {
appConfirmCancel()
  };
  handlers["h_189fb081df23"] = function (event) {
window.location.reload()
  };
  handlers["h_18f6f2d09389"] = function (event) {
cmChangeView('product')
  };
  handlers["h_196e4b302234"] = function (event) {
tsPickQuickRange('last_year')
  };
  handlers["h_19874ac05672"] = function (event) {
peFilter()
  };
  handlers["h_1acc0e30f77d"] = function (event) {
tplOpen()
  };
  handlers["h_1acfcd79ab1a"] = function (event) {
openSupplierGroupModal(); return false;
  };
  handlers["h_1af963bcbc50"] = function (event) {
tsPickQuickRange('all')
  };
  handlers["h_1bbb277ff47a"] = function (event) {
tsPickQuickRange('yesterday')
  };
  handlers["h_1f15b78d2b6b"] = function (event) {
tsCloseApprove()
  };
  handlers["h_1fb7d472691a"] = function (event) {
hCalc()
  };
  handlers["h_2001d83ddd8e"] = function (event) {
empSalaryOpen()
  };
  handlers["h_2034f9800f65"] = function (event) {
printProductLabelSheet('a4_65')
  };
  handlers["h_207ba624a412"] = function (event) {
accOpen('passwordModal')
  };
  handlers["h_2158bdbb7bc5"] = function (event) {
addCommissionRow()
  };
  handlers["h_216bc7dc75d7"] = function (event) {
orderDeliveryChoosePreset('last_month', 'Tháng trước')
  };
  handlers["h_218aa7865887"] = function (event) {
lvExport()
  };
  handlers["h_22c4d1a5359f"] = function (event) {
closeEmployeeEditModal()
  };
  handlers["h_22e862514254"] = function (event) {
submitPO('completed')
  };
  handlers["h_22f67c888c33"] = function (event) {
tsPickQuickRange('this_week')
  };
  handlers["h_236b9a8acacd"] = function (event) {
lvToggleCalendar()
  };
  handlers["h_2374d807787f"] = function (event) {
printProductLabelSheet('jewelry')
  };
  handlers["h_23799720ec87"] = function (event) {
hOpen()
  };
  handlers["h_249788ac5d4d"] = function (event) {
openEmployeeCreateModal()
  };
  handlers["h_24a6c1a2befd"] = function (event) {
event.preventDefault();
                                        this.closest('form').submit();
  };
  handlers["h_25d462e0b441"] = function (event) {
closeShowEmployeeDeleteModal()
  };
  handlers["h_2635aa27afbb"] = function (event) {
empShiftRemoveRow(this)
  };
  handlers["h_2684b6fda269"] = function (event) {
closeProductCreateModal()
  };
  handlers["h_285a9fd8b562"] = function (event) {
event.stopPropagation(); openProductCopyModalFromButton(this)
  };
  handlers["h_289fd083bc36"] = function (event) {
lvImport()
  };
  handlers["h_29cec185abcf"] = function (event) {
empSchedEmpFilter(this)
  };
  handlers["h_2a687decea90"] = function (event) {
brClose()
  };
  handlers["h_2b3167716778"] = function (event) {
fillOrderInfo(this)
  };
  handlers["h_2c6e0c0d5b38"] = function (event) {
accShowPassword(this)
  };
  handlers["h_2ce3d6f1e607"] = function (event) {
supplierCalendarChooseToday()
  };
  handlers["h_2ce8cf9589ca"] = function (event) {
event.stopPropagation()
  };
  handlers["h_2e632ddcc8bd"] = function (event) {
zlShareLink()
  };
  handlers["h_30a57f14c607"] = function (event) {
closeSupplierCreateModal()
  };
  handlers["h_3136ff4bac4b"] = function (event) {
saveEmployeeGroup()
  };
  handlers["h_32e11c125557"] = function (event) {
orderDeliveryChoosePreset('this_week', 'Tuần này')
  };
  handlers["h_33e7b93b6d5b"] = function (event) {
closeCustomerAddrModal()
  };
  handlers["h_342c995c21c9"] = function (event) {
formatProductEditor('editProductDescriptionEditor', 'italic')
  };
  handlers["h_367e97c32f06"] = function (event) {
productBulkDelete()
  };
  handlers["h_3720a0f31485"] = function (event) {
appFeedbackClose()
  };
  handlers["h_37cb67536fd0"] = function (event) {
tsToggleApproveTimeMenu()
  };
  handlers["h_385ceca149ca"] = function (event) {
hSave()
  };
  handlers["h_3909c5b38651"] = function (event) {
empAttSave()
  };
  handlers["h_397c5eee26a1"] = function (event) {
document.getElementById('productModalGalleryImageInput')?.click()
  };
  handlers["h_39917818439c"] = function (event) {
closeSupplierGroupModal()
  };
  handlers["h_39f831a942c7"] = function (event) {
document.getElementById('editProductGalleryImageInput')?.click()
  };
  handlers["h_3b7b0d13ccba"] = function (event) {
event.stopPropagation(); this.closest('.kiot-help-box').classList.toggle('open')
  };
  handlers["h_3c7447591919"] = function (event) {
openCategoryQuickModal('productCreateForm')
  };
  handlers["h_3ccd57e4ea31"] = function (event) {
empPayCycle()
  };
  handlers["h_3d986df59ca9"] = function (event) {
document.getElementById('employeeImportInput').click()
  };
  handlers["h_3dca5bfd9fa5"] = function (event) {
empCreateAccountClose()
  };
  handlers["h_3dd961b37c29"] = function (event) {
removeProductAttributeRow(this)
  };
  handlers["h_3e240d6b2e60"] = function (event) {
psOpenAdvanced()
  };
  handlers["h_403cf0c9b409"] = function (event) {
addBonusRow()
  };
  handlers["h_4043bf7516a0"] = function (event) {
supplierChoosePreset('last_year', 'Năm trước')
  };
  handlers["h_41cf38207ca0"] = function (event) {
empSchedNext()
  };
  handlers["h_41d12e0fa099"] = function (event) {
orderDeliveryChoosePreset('yesterday', 'Hôm qua')
  };
  handlers["h_4360268c7a90"] = function (event) {
alOpen()
  };
  handlers["h_4574620e13a4"] = function (event) {
lvThisWeek()
  };
  handlers["h_45b3b564068a"] = function (event) {
dvPlaceholder(event, 'Chưa có file cài đặt, liên hệ bộ phận hỗ trợ để được cấp.')
  };
  handlers["h_45c5b3cfb8c9"] = function (event) {
onSupplierSearchInput()
  };
  handlers["h_45f36d656f8a"] = function (event) {
appConfirmAccept()
  };
  handlers["h_468bea254fcf"] = function (event) {
accCancelTwoFactor()
  };
  handlers["h_47f5fade3452"] = function (event) {
supplierChoosePreset('last_month', 'Tháng trước')
  };
  handlers["h_4855aa359cdd"] = function (event) {
empShiftOpen()
  };
  handlers["h_48b870ae7d91"] = function (event) {
previewCustomerAvatar(this)
  };
  handlers["h_497e23a73760"] = function (event) {
tsPickQuickRange('today')
  };
  handlers["h_4a3741ea1d30"] = function (event) {
alFmt(this)
  };
  handlers["h_4b723508337f"] = function (event) {
empAttClose()
  };
  handlers["h_4bd2437269cb"] = function (event) {
toggleRecovery()
  };
  handlers["h_4c2c95a6f2e0"] = function (event) {
cmChangeView('employee')
  };
  handlers["h_4c65b1c15e16"] = function (event) {
orderDeliveryChoosePreset('last_quarter', 'Quý trước')
  };
  handlers["h_4ca80e8fda6a"] = function (event) {
psToggleCycle()
  };
  handlers["h_4d80ebcb340c"] = function (event) {
empSchedOpen()
  };
  handlers["h_4db1e45a5383"] = function (event) {
orderDeliveryChoosePreset('this_quarter', 'Quý này')
  };
  handlers["h_4e0b0ca13b3e"] = function (event) {
orderDeliveryChoosePreset('this_month', 'Tháng này')
  };
  handlers["h_4e6c5acbe6ce"] = function (event) {
orderDeliveryChoosePreset('last_30_days', '30 ngày qua')
  };
  handlers["h_4ef5f6ec2c26"] = function (event) {
toggleEmployeeAccordion(this)
  };
  handlers["h_506750939233"] = function (event) {
orderDeliveryCloseTimePopups()
  };
  handlers["h_50ed946291aa"] = function (event) {
peSave()
  };
  handlers["h_529978ba7ef8"] = function (event) {
formatProductEditor('createProductDescriptionEditor', 'bold')
  };
  handlers["h_52c503eda06e"] = function (event) {
supplierChoosePreset('last_week', 'Tuần trước')
  };
  handlers["h_53580af56536"] = function (event) {
submitPO()
  };
  handlers["h_5361be7f90bf"] = function (event) {
closeSupplierDeleteModal()
  };
  handlers["h_53b715b90572"] = function (event) {
closeDeleteModal()
  };
  handlers["h_541fb5f34ca1"] = function (event) {
empShiftClose()
  };
  handlers["h_55d0d1d87935"] = function (event) {
closeEmployeeStopWorkModal()
  };
  handlers["h_5605645c1ff5"] = function (event) {
addProductAttributeRow('createProductAttributes')
  };
  handlers["h_57f4be55982c"] = function (event) {
empSalarySave()
  };
  handlers["h_589c34ca4b6d"] = function (event) {
submitPO('draft')
  };
  handlers["h_594841d18238"] = function (event) {
fillProductInfo(this)
  };
  handlers["h_59c492a04348"] = function (event) {
selectChannelIcon('🛍️')
  };
  handlers["h_5a3205f0a1c9"] = function (event) {
supplierChoosePreset('yesterday', 'Hôm qua')
  };
  handlers["h_5aa474b02188"] = function (event) {
openSupplierCreateModal()
  };
  handlers["h_5b8e73e899db"] = function (event) {
event.stopPropagation(); openCustomerEditModal(this)
  };
  handlers["h_5cc47ada6007"] = function (event) {
peLock()
  };
  handlers["h_5d361f511b7a"] = function (event) {
empRemoveStaffBlock(this)
  };
  handlers["h_5d3add31dd05"] = function (event) {
dvPlaceholder(event, 'Hướng dẫn đang được cập nhật.')
  };
  handlers["h_5da8afb59344"] = function (event) {
empShiftSave()
  };
  handlers["h_5e928cc92a8e"] = function (event) {
hEdit(this)
  };
  handlers["h_5e9605cf947a"] = function (event) {
supplierOpenQuickTime(event)
  };
  handlers["h_5ea125de8519"] = function (event) {
orderDeliveryChoosePreset('all', 'Toàn thời gian')
  };
  handlers["h_5ee12bf3c039"] = function (event) {
hFmt(this)
  };
  handlers["h_5f9d423fca3f"] = function (event) {
this.closest('.image-upload-box').querySelector('input[type=file]').click()
  };
  handlers["h_5ff840f5fd20"] = function (event) {
tsApproveTab('attendance', this)
  };
  handlers["h_600598a9f54d"] = function (event) {
empPayrollSave()
  };
  handlers["h_6056ae075bf3"] = function (event) {
empAddStaffBlock()
  };
  handlers["h_61301c5419c6"] = function (event) {
tsPickQuickRange('last_week')
  };
  handlers["h_639f42c49368"] = function (event) {
formatProductEditor('createProductDescriptionEditor', 'insertUnorderedList')
  };
  handlers["h_64298b39fe11"] = function (event) {
tsSetPeriod('month')
  };
  handlers["h_64550dee9c21"] = function (event) {
openProductCreateModal()
  };
  handlers["h_650e857032d5"] = function (event) {
printProductLabelSheet('roll_1')
  };
  handlers["h_651e5aeb233e"] = function (event) {
supplierChoosePreset('this_quarter', 'Quý này')
  };
  handlers["h_655738b9b717"] = function (event) {
cmShowImportFileName(this)
  };
  handlers["h_66de5a7d0c41"] = function (event) {
tplClose()
  };
  handlers["h_67ee95887090"] = function (event) {
empSalBulkApply(this.value)
  };
  handlers["h_69351e149d01"] = function (event) {
orderDeliveryChoosePreset('last_7_days', '7 ngày qua')
  };
  handlers["h_6ad84cbe5ec4"] = function (event) {
openLabelModal(this)
  };
  handlers["h_6b4b8a2f3ea4"] = function (event) {
event.stopPropagation(); printProductLabelFromButton(this)
  };
  handlers["h_6b52b9407629"] = function (event) {
previewEmployeeAvatar(this)
  };
  handlers["h_6edb37326535"] = function (event) {
onSupplierStatusPill(this)
  };
  handlers["h_702960f2e17a"] = function (event) {
tsSetView('employee')
  };
  handlers["h_70e578782cf9"] = function (event) {
closeCustomerCreateModal()
  };
  handlers["h_7109c8686971"] = function (event) {
supplierToggleAll(this)
  };
  handlers["h_710e84babf06"] = function (event) {
supplierBulkDelete()
  };
  handlers["h_713a9750a234"] = function (event) {
supplierChoosePreset('this_year', 'Năm nay')
  };
  handlers["h_725f5b483c99"] = function (event) {
alSave()
  };
  handlers["h_72a178a18215"] = function (event) {
orderDeliveryOpenQuickTime(event)
  };
  handlers["h_7311e0dda1de"] = function (event) {
closeLabelModal()
  };
  handlers["h_73346e81befa"] = function (event) {
empPayrollOpen()
  };
  handlers["h_734d9c9935a2"] = function (event) {
return confirm('Xóa đánh giá này?')
  };
  handlers["h_73a214d1f8b2"] = function (event) {
onSupplierGroupChange()
  };
  handlers["h_73abccffcd97"] = function (event) {
document.getElementById('customerImportInput').click()
  };
  handlers["h_770451efcbae"] = function (event) {
event.stopPropagation(); this.classList.toggle('open')
  };
  handlers["h_77a58f308f80"] = function (event) {
cmFilterRule(this.value)
  };
  handlers["h_78260cd239f3"] = function (event) {
event.stopPropagation(); toggleSupplierStatus(this)
  };
  handlers["h_7830c5ebd537"] = function (event) {
document.getElementById('logoutForm').submit()
  };
  handlers["h_79b1a040bb3f"] = function (event) {
document.getElementById('productImportInput').click()
  };
  handlers["h_79d597b28548"] = function (event) {
orderBulkDelete()
  };
  handlers["h_7a3a93d9b6ce"] = function (event) {
tsSetPeriod('day')
  };
  handlers["h_7a4eb86479f2"] = function (event) {
psSetCycle('all', 'Chọn kỳ hạn trả lương')
  };
  handlers["h_7ab840ffbd4a"] = function (event) {
downloadPoTemplate(event)
  };
  handlers["h_7ba2ce220309"] = function (event) {
accToggleTwoFactor(this)
  };
  handlers["h_7c00407f651c"] = function (event) {
formatProductEditor('editProductDescriptionEditor', 'bold')
  };
  handlers["h_7e7771c22c08"] = function (event) {
applyQuickCategory()
  };
  handlers["h_7e8ed4f61c44"] = function (event) {
alClose()
  };
  handlers["h_7ee5326e326f"] = function (event) {
empSchedClose()
  };
  handlers["h_80321719821a"] = function (event) {
peCalc()
  };
  handlers["h_81739aca7560"] = function (event) {
supplierChoosePreset('this_month', 'Tháng này')
  };
  handlers["h_819ebcf26202"] = function (event) {
exportOrdersList()
  };
  handlers["h_81f4f49973c8"] = function (event) {
lvModalSave()
  };
  handlers["h_82770976df12"] = function (event) {
selectChannelIcon('🛒')
  };
  handlers["h_8310faffb3d3"] = function (event) {
zlSave()
  };
  handlers["h_838cc39b8cf1"] = function (event) {
lvModalClose()
  };
  handlers["h_857dc991ce9c"] = function (event) {
closeBrandQuickModal()
  };
  handlers["h_85f2271798cc"] = function (event) {
closeShowEmployeeEditModal()
  };
  handlers["h_881e9178a000"] = function (event) {
closeCustomerEditModal()
  };
  handlers["h_898b69d2ca0c"] = function (event) {
empSalFmt(this)
  };
  handlers["h_8d3247c1100a"] = function (event) {
tsTogglePeriodMenu()
  };
  handlers["h_8dc75f2abcd9"] = function (event) {
empAddStaffClose()
  };
  handlers["h_8e73b539efe5"] = function (event) {
brSave()
  };
  handlers["h_8f5b00d2995b"] = function (event) {
return confirm('Xóa đơn hàng này? Tồn kho sản phẩm sẽ được cộng lại.')
  };
  handlers["h_8f70b5351463"] = function (event) {
lvRender()
  };
  handlers["h_8fa2a5457581"] = function (event) {
accRevokeOthers()
  };
  handlers["h_9047edd7b4f4"] = function (event) {
removeRow(this)
  };
  handlers["h_924c62f35135"] = function (event) {
formatProductEditor('createProductDescriptionEditor', 'italic')
  };
  handlers["h_93c2e806465a"] = function (event) {
empSchedAddClose()
  };
  handlers["h_94a984a11066"] = function (event) {
empSchedToggleDay(this)
  };
  handlers["h_95be5afee20b"] = function (event) {
accClose('profileModal')
  };
  handlers["h_95c25cc24657"] = function (event) {
profileShowSection('purchase', this)
  };
  handlers["h_9656b82741cd"] = function (event) {
cmCloseCreate()
  };
  handlers["h_98286c74858d"] = function (event) {
ddFmt(this)
  };
  handlers["h_985ccc687a59"] = function (event) {
addRow()
  };
  handlers["h_9878e51c8ebf"] = function (event) {
event.preventDefault();
                                                this.closest('form').submit();
  };
  handlers["h_99b2d32fbbbf"] = function (event) {
customerBulkDelete()
  };
  handlers["h_99f7fab115cb"] = function (event) {
submitChannel()
  };
  handlers["h_9a3d8299d39b"] = function (event) {
toggleCustomerTypeFields(this.form)
  };
  handlers["h_9b0dc5c09d03"] = function (event) {
selectChannelIcon('📱')
  };
  handlers["h_9c3104b7f8c4"] = function (event) {
event.preventDefault()
  };
  handlers["h_9ce21ce4b6d3"] = function (event) {
slOpen()
  };
  handlers["h_9ce76eb58192"] = function (event) {
cmCloseImport()
  };
  handlers["h_9e9ba8278afa"] = function (event) {
saveCustomerAddr()
  };
  handlers["h_9fb2b0789cb0"] = function (event) {
tsPickQuickRange('last_30')
  };
  handlers["h_a00f6d7e6765"] = function (event) {
supplierChoosePreset('last_7_days', '7 ngày qua')
  };
  handlers["h_a07cfb779eed"] = function (event) {
orderDeliveryChoosePreset('last_week', 'Tuần trước')
  };
  handlers["h_a16f82165279"] = function (event) {
psApplySearch()
  };
  handlers["h_a1b97aa70318"] = function (event) {
tsToggleRangePopover()
  };
  handlers["h_a2bd7407dc3c"] = function (event) {
openBrandQuickModal('editProductBrandInput')
  };
  handlers["h_a32461352c59"] = function (event) {
tsPickQuickRange('this_year')
  };
  handlers["h_a32f28f77d38"] = function (event) {
ddSave()
  };
  handlers["h_a44d8a201439"] = function (event) {
empAccPick(this)
  };
  handlers["h_a4d564aa2dfa"] = function (event) {
toggleCustomerStatus(this)
  };
  handlers["h_a57f8c3ca353"] = function (event) {
empSchedJumpTo(this.value)
  };
  handlers["h_a6296d41a938"] = function (event) {
tsSetPeriod('week')
  };
  handlers["h_a7072eec4819"] = function (event) {
psCloseCreate()
  };
  handlers["h_a7471a1e1e4f"] = function (event) {
ddEdit(this)
  };
  handlers["h_a88156585404"] = function (event) {
exportProductPrintSample()
  };
  handlers["h_a88e58bb2736"] = function (event) {
empSchedPrev()
  };
  handlers["h_a98ac03b966b"] = function (event) {
empSalaryClose()
  };
  handlers["h_a9b2822ba0fd"] = function (event) {
poBulkDelete()
  };
  handlers["h_a9daa00d1146"] = function (event) {
submitPR('draft')
  };
  handlers["h_ab051af6b0fb"] = function (event) {
closeProductEditModal()
  };
  handlers["h_ab8cb7ab8c59"] = function (event) {
empTogglePass('accPass', this)
  };
  handlers["h_ad2a309f68a1"] = function (event) {
empAddStaffSave()
  };
  handlers["h_afafb4406565"] = function (event) {
applyQuickBrand()
  };
  handlers["h_afb15b933bdf"] = function (event) {
empTogglePass('accPass2', this)
  };
  handlers["h_b218973bd9c7"] = function (event) {
slSave()
  };
  handlers["h_b25457f761e4"] = function (event) {
lvSearchFocus()
  };
  handlers["h_b2b9bdfbc5bd"] = function (event) {
empSchedToggleRepeat()
  };
  handlers["h_b4660dab4007"] = function (event) {
submitDeleteForm()
  };
  handlers["h_b5dd13cc867a"] = function (event) {
openCategoryQuickModal('productEditForm')
  };
  handlers["h_b7069dd879c1"] = function (event) {
tplToggle('bonus')
  };
  handlers["h_b7805e08b2a6"] = function (event) {
window.print()
  };
  handlers["h_b859ef164c13"] = function (event) {
printLabels()
  };
  handlers["h_b89dcde29615"] = function (event) {
cmSaveItems()
  };
  handlers["h_b8a97a968798"] = function (event) {
addDeductionRow()
  };
  handlers["h_b8d46664e6c7"] = function (event) {
document.getElementById('orderImportInput').click()
  };
  handlers["h_b97fec93537b"] = function (event) {
brOpen(this)
  };
  handlers["h_ba85c0a4bf49"] = function (event) {
empPayBuildPeriods()
  };
  handlers["h_bb39f5f15c46"] = function (event) {
lvImportFile(event)
  };
  handlers["h_bcf68a6761c4"] = function (event) {
profileShowPane('history', this)
  };
  handlers["h_bd6a1c52c9ea"] = function (event) {
fillReceiverFromCustomer()
  };
  handlers["h_bddd9f8482ea"] = function (event) {
submitPR('completed')
  };
  handlers["h_be6d6f2e02b3"] = function (event) {
tsSetView('shift')
  };
  handlers["h_bef0f77a7629"] = function (event) {
tplEdit(this)
  };
  handlers["h_bf5a6ae6e1ab"] = function (event) {
employeeBulkDelete()
  };
  handlers["h_bf7172b27aa1"] = function (event) {
tsApproveTab('employee', this)
  };
  handlers["h_c1334449e728"] = function (event) {
cmOpenCreate()
  };
  handlers["h_c204b35acd26"] = function (event) {
psOpenCreate()
  };
  handlers["h_c2179665b08f"] = function (event) {
empAttOpen()
  };
  handlers["h_c3b893904afe"] = function (event) {
tplToggle('commission')
  };
  handlers["h_c4e8f5f48532"] = function (event) {
document.getElementById('poExcelFile').click()
  };
  handlers["h_c634a8df5276"] = function (event) {
openCustomerCreateModal()
  };
  handlers["h_c6725cfcc152"] = function (event) {
lvWeek(-7)
  };
  handlers["h_c69d08fe2347"] = function (event) {
lvModalRenderList()
  };
  handlers["h_c75dbbb4edea"] = function (event) {
cmOpenImport()
  };
  handlers["h_c76270eae061"] = function (event) {
saveSupplierGroup()
  };
  handlers["h_c88f6fd88fc2"] = function (event) {
formatProductEditor('editProductDescriptionEditor', 'insertUnorderedList')
  };
  handlers["h_c8be31b79f37"] = function (event) {
orderDeliveryOpenCustomCalendar(event)
  };
  handlers["h_c8ccd21a2b45"] = function (event) {
orderDeliveryCalendarChooseToday()
  };
  handlers["h_c90b730a14ab"] = function (event) {
tplSave()
  };
  handlers["h_c963feca45d8"] = function (event) {
supplierChoosePreset('today', 'Hôm nay')
  };
  handlers["h_c97d8f459872"] = function (event) {
empCreateAccountOpenDD(this)
  };
  handlers["h_c9d981d6bb03"] = function (event) {
psSetCycle('custom', 'Tùy chọn')
  };
  handlers["h_ca0a5a3ce024"] = function (event) {
accCopySecret()
  };
  handlers["h_ca3ba09a074d"] = function (event) {
closeEmployeeCreateModal()
  };
  handlers["h_caa704f062f5"] = function (event) {
empShiftCalc(this)
  };
  handlers["h_cae5f05ab7af"] = function (event) {
slCalc()
  };
  handlers["h_caea5dc2fc43"] = function (event) {
openChannelModal(event)
  };
  handlers["h_cb1892bdfcf0"] = function (event) {
selectChannelIcon('🌐')
  };
  handlers["h_cd7550d80a2b"] = function (event) {
closeCategoryQuickModal()
  };
  handlers["h_ce995b0c2c9b"] = function (event) {
orderDeliveryChoosePreset('today', 'Hôm nay')
  };
  handlers["h_cf5fe4969db2"] = function (event) {
accOpen('profileModal')
  };
  handlers["h_cfadc5e43ab9"] = function (event) {
pePay()
  };
  handlers["h_d02cf701cc6f"] = function (event) {
empCreateAccountSave()
  };
  handlers["h_d062c7d0545d"] = function (event) {
orderDeliveryChoosePreset('last_year', 'Năm trước')
  };
  handlers["h_d229dc15b48d"] = function (event) {
return confirm('Xóa hóa đơn này?')
  };
  handlers["h_d4a70cbd06cb"] = function (event) {
calculateRow(this)
  };
  handlers["h_d66466f5244d"] = function (event) {
supplierChoosePreset('this_week', 'Tuần này')
  };
  handlers["h_d6cc4b587b8d"] = function (event) {
addProductAttributeRow('editProductAttributes')
  };
  handlers["h_d730d3d5b79f"] = function (event) {
supplierCloseTimePopups()
  };
  handlers["h_d78bab043c82"] = function (event) {
profileShowPane('info', this)
  };
  handlers["h_d7c7c59a166d"] = function (event) {
closeCustomerGroupModal()
  };
  handlers["h_d7d40a68703e"] = function (event) {
closeProductPrintLabelModal()
  };
  handlers["h_d8921bc56392"] = function (event) {
appFeedbackOpen()
  };
  handlers["h_d91974d7fd78"] = function (event) {
accClose('recoveryModal');location.reload()
  };
  handlers["h_daee688ee8cb"] = function (event) {
productToggleAll(this)
  };
  handlers["h_db5c0f8fa3a6"] = function (event) {
addAllowanceRow()
  };
  handlers["h_db91356b9319"] = function (event) {
profileShowSection('shop', this)
  };
  handlers["h_dba116ff68a5"] = function (event) {
event.preventDefault(); appToast('Đã sao chép đường dẫn (demo)', true)
  };
  handlers["h_dbb15c477258"] = function (event) {
event.stopPropagation(); this.closest('.kiot-user-box').classList.toggle('open')
  };
  handlers["h_dc43d0aba41a"] = function (event) {
selectChannelIcon('🚚')
  };
  handlers["h_dddc7c1542be"] = function (event) {
slClose()
  };
  handlers["h_dfb05cf3e97b"] = function (event) {
tkToggleHalf()
  };
  handlers["h_e095a11ebe3e"] = function (event) {
tplToggle('allowance')
  };
  handlers["h_e0e94d139664"] = function (event) {
empAccFilter(this)
  };
  handlers["h_e4985c965198"] = function (event) {
alEdit(this)
  };
  handlers["h_e5d33aeda511"] = function (event) {
empSchedAddSave()
  };
  handlers["h_e72a73ddd3ef"] = function (event) {
empSchedSelectAllDays()
  };
  handlers["h_e76af3bd8955"] = function (event) {
supplierApplyCustomCalendar()
  };
  handlers["h_e77d8b35c1df"] = function (event) {
tsPickQuickRange('last_7')
  };
  handlers["h_e936b225c605"] = function (event) {
ddClose()
  };
  handlers["h_e99df9e5ee33"] = function (event) {
lvWeek(7)
  };
  handlers["h_ea298da6cff6"] = function (event) {
tsRangeToday()
  };
  handlers["h_eaa085ebaa87"] = function (event) {
openEmployeeGroupModal()
  };
  handlers["h_eac010c79755"] = function (event) {
psStoreSheet()
  };
  handlers["h_ead93aa1da8a"] = function (event) {
orderDeliveryApplyCustomCalendar()
  };
  handlers["h_eb55bf575e0f"] = function (event) {
appFeedbackSend()
  };
  handlers["h_ec184be1e9e2"] = function (event) {
psCancelSheet()
  };
  handlers["h_ed9d5710ba5f"] = function (event) {
closeSupplierEditModal()
  };
  handlers["h_ee72466b0b5e"] = function (event) {
event.stopPropagation(); this.previousElementSibling.click();
  };
  handlers["h_ef2c85d0b0e5"] = function (event) {
event.stopPropagation(); appToast('Tính năng đổi ngôn ngữ đang phát triển', true); this.closest('.kiot-language').classList.remove('open');
  };
  handlers["h_eff42b9d3a9c"] = function (event) {
tsPickQuickRange('this_month')
  };
  handlers["h_f1165865fec6"] = function (event) {
handlePoExcel(this)
  };
  handlers["h_f1d3ea6da661"] = function (event) {
openCustomerGroupModal()
  };
  handlers["h_f207786d5b08"] = function (event) {
openBrandQuickModal()
  };
  handlers["h_f273ab73fb07"] = function (event) {
this.classList.toggle('on')
  };
  handlers["h_f32255ee874c"] = function (event) {
psCloseCancel()
  };
  handlers["h_f3b73800bbb4"] = function (event) {
tsRender()
  };
  handlers["h_f485601edf3c"] = function (event) {
this.form.submit()
  };
  handlers["h_f49ba7da2073"] = function (event) {
this.closest('label').querySelector('input[type=file]').click()
  };
  handlers["h_f4a9d173aaed"] = function (event) {
slEdit(this)
  };
  handlers["h_f57638cb3e99"] = function (event) {
document.getElementById('cmImportFile').click()
  };
  handlers["h_f62b2a0d5264"] = function (event) {
supplierChoosePreset('last_quarter', 'Quý trước')
  };
  handlers["h_f729b92973b5"] = function (event) {
accClose('passwordModal')
  };
  handlers["h_f959f9d7efbc"] = function (event) {
supplierChoosePreset('all', 'Toàn thời gian')
  };
  handlers["h_fc46962eafbd"] = function (event) {
tsChangeWeek(7)
  };
  handlers["h_fdcbd684e72a"] = function (event) {
tsOpenApprove()
  };
  handlers["h_fee5c4c86d40"] = function (event) {
empAccToggle(this)
  };
  handlers["h_ff35c6f6e62a"] = function (event) {
updateReturnRefund()
  };
  handlers["h_ff64112ac7ad"] = function (event) {
empAddStaffOpen()
  };
  handlers["h_ff937c5e9a44"] = function (event) {
tsPickQuickRange('this_quarter')
  };
  handlers["h_ffbcf39a4dd4"] = function (event) {
tsPickQuickRange('last_quarter')
  };
  const eventNames = ["click","change","input","submit","load","error","keyup","keydown","keypress","focus","blur","mouseover","mouseout"];
  function bindElement(el) {
    if (!(el instanceof Element)) return;
    for (const eventName of eventNames) {
      const attr = `data-ia-on-${eventName}`;
      const key = el.getAttribute(attr);
      if (!key) continue;
      const marker = `iaBound${eventName[0].toUpperCase()}${eventName.slice(1)}`;
      if (el.dataset[marker] === "1") continue;
      const fn = handlers[key];
      if (typeof fn !== "function") { console.error("Missing extracted event handler:", key, el); continue; }
      el.addEventListener(eventName, function (event) {
        const result = fn.call(this, event);
        if (result === false) { event.preventDefault(); event.stopPropagation(); }
      });
      el.dataset[marker] = "1";
    }
  }
  function applyDynamicStyles(root) {
    const nodes = [];
    if (root instanceof Element && (root.hasAttribute("data-ia-bg") || root.hasAttribute("data-ia-color"))) nodes.push(root);
    if (root.querySelectorAll) nodes.push(...root.querySelectorAll("[data-ia-bg],[data-ia-color]"));
    for (const el of nodes) {
      if (el.dataset.iaBg) el.style.setProperty("--ia-bg", el.dataset.iaBg);
      if (el.dataset.iaColor) el.style.setProperty("--ia-color", el.dataset.iaColor);
    }
  }
  function bindRoot(root) {
    if (root instanceof Element) bindElement(root);
    if (root.querySelectorAll) root.querySelectorAll(eventNames.map(n => `[data-ia-on-${n}]`).join(",")).forEach(bindElement);
    applyDynamicStyles(root);
  }
  bindRoot(document);
  new MutationObserver(records => {
    for (const record of records) for (const node of record.addedNodes) if (node instanceof Element) bindRoot(node);
  }).observe(document.documentElement, { childList: true, subtree: true });
})();
