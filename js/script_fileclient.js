var app = new Vue ({
  el: '#app',
  
  data: {
    files: [],
    showUploads: false,
    removeCard: [],
    imageUrlArray: [],
    itemToDelete: '',
    checkboxes: [],
  },
    
  methods: {
    listUploads(e) {
      this.showUploads = true;
      let files = e.srcElement.files;

      if(files) {
        this.files = files;
      }
      
      let self = this;
                  
      for (var index = 0; index < files.length; index++) {
        // generate a new FileReader object
        var reader = new FileReader();

        // inject an image with the src url
        reader.onload = function(event) {
          const imageUrl = event.target.result;
          const thumb = document.querySelectorAll('.thumb')[index];
          self.imageUrlArray.push(imageUrl);
        }

        // when the file is read it triggers the onload 
        // event above.
        reader.readAsDataURL(files[index]);
      }
    },
    deleteItem: function(e) {
      let currentFiles = app.files;
      let target = toString(e.srcElement.value);
      let parentCard = e.srcElement.parentNode.parentNode;
      
      parentCard.classList.toggle('hidden');
      setTimeout(() => {
        parentCard.style.display = 'none';
      }, 1000);
    },
    uploadFiles(e) {
      let cardArray = [];
      
      let fileCount = app.files.length;
      for(let i = 0; i < fileCount; i++) {
        cardArray.push(`card-${i}`);
      }
      
      let cardIdsArray = [];
      
      cardArray.forEach((ref) => {

        let currentCard = document.getElementById(app.$refs[ref][0].id);
        cardIdsArray.push(currentCard);
      });
      
      cardIdsArray.forEach((id) => {
        // check if card is ticked for upload
        
        console.log(app.checkboxes);
        
        // if checkbox for this card is checked, set flag
        const uploadFlag = id.querySelectorAll('[type="checkbox"]:checked');

        // if this card has upload flag, upload
        if(uploadFlag) {
          id.classList.toggle('is-uploading');

          setTimeout(() => {
            id.classList.toggle('hidden');

            setTimeout(() => {
              id.style.display = 'none';
            }, 1000);
          }, 1000);
        }
      });

      // clear files
      app.files = [];  
    },  
    
    resetFileField(e) {
      console.log('reset');
      const fileInput = app.$refs['file-input'];
      console.log(typeof(fileInput));
      fileInput.value = '';
      app.files = [];
    },
  },
  
  filters: {
    
    addOne(val) {
      let output = Number(val);
      output += 1;
      return output;
    },
    
    getIndexedImage(val, index) {
      // console.log(`This: ${val}`);
      return val[index];
    },
    
    formatBytes(a, b) {
      if (0 == a) return "0 Bytes";
      var c = 1024,
          d = b || 2,
          e = ["Bytes", "KB", "MB", "GB", "TB", "PB", "EB", "ZB", "YB"],
          f = Math.floor(Math.log(a) / Math.log(c));
      return parseFloat((a / Math.pow(c, f)).toFixed(d)) + " " + e[f]
    }
  }
});