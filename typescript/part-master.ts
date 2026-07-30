// export class PartMaster{
//     private data:any;
//     private openmodel:any=null;
//     private close_cross_model:any=null;
//     private cancel_model:any=null;
//
//     public constructor(){
//         this.initialize();
//         this.operationStart();
//
//         document.addEventListener('keydown', (e) => {
//             if(e.key === 'Escape')this.closeAddPartModal();
//         });
//     }
//
//     public initialize():void{
//         this.openmodel=document.getElementById("openmodel") as HTMLElement;
//         this.close_cross_model=document.getElementById("close_cross_model") as HTMLElement;
//         this.cancel_model=document.getElementById("cancel_model") as HTMLElement;
//     }
//
//     public operationStart(){
//         if(this.openmodel instanceof HTMLElement){
//             this.openmodel.addEventListener("click",()=>{
//                 this.openAddPartModal();
//             });
//         }
//         if(this.close_cross_model instanceof HTMLElement){
//             this.close_cross_model.addEventListener("click",()=>{
//                 this.closeAddPartModal();
//             })
//         }
//         if(this.cancel_model instanceof HTMLElement){
//             this.cancel_model.addEventListener("click",()=>{
//                 this.closeAddPartModal();
//             })
//         }
//     }
//
//     public getData(data:any|null):void{
//         this.data = data;
//     }
//
//
//
//
//     public onApFileChange():void{
//         // const input = document.getElementById('apImageFile') as HTMLInputElement;
//         // const file = input.files && input.files[0];
//         // if(!file) return;
//         // document.getElementById('apFileName').textContent = file.name;
//         // document.getElementById('apPreviewImg').src = URL.createObjectURL(file);
//         // document.getElementById('apDropzoneEmpty').classList.add('hidden');
//         // const preview = document.getElementById('apDropzonePreview');
//         // preview.classList.remove('hidden');
//         // preview.classList.add('flex');
//     }
//     public removeApImage(event:any):void{
//         event.stopPropagation();
//         // document.getElementById('apImageFile').value = '';
//         // document.getElementById('apDropzoneEmpty').classList.remove('hidden');
//         // const preview = document.getElementById('apDropzonePreview');
//         // preview.classList.add('hidden');
//         // preview.classList.remove('flex');
//     }
// }
//
