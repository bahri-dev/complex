
const SocketClient = function() {
  // socket create and connect to server
  this.socket = io.connect(BASE_URL, {path: "/socket.io"});

  // callback functions
  this.callbacks = {};
};

SocketClient.prototype.setCallbacks = function(callbacks) {
  // callback functions
  this.callbacks = callbacks;
  
  // register
  this.register();
};

SocketClient.prototype.register = function() {
  const that = this;

  // connected event
  this.socket.on(EVENT_CONNECTED, function(msg) {
    try {
      if (msg.status == STATUS_SUCCESS) {

        if (typeof that.callbacks.connected === "function") {
          that.callbacks.connected(msg);
        }
      }
    }
    catch(e){
      console.log(EVENT_CONNECTED, e);
    }
  });

  // disconnected event
  this.socket.on(EVENT_DISCONNECTED, function(msg) {
    try {
      if (msg.status == STATUS_SUCCESS) {

        if (typeof that.callbacks.disconnected === "function") {
          that.callbacks.disconnected(msg);
        }
      }
    }
    catch(e){
      console.log(EVENT_DISCONNECTED, e);
    }
  });

  // chat send event
  this.socket.on(EVENT_CHAT_SEND, function(msg){
    try {
      if (msg.status == STATUS_SUCCESS) {

        if (typeof that.callbacks.receive === "function") {
          that.callbacks.receive(msg);
        }
      }
    }
    catch(e){
      console.log(EVENT_CHAT_SEND, e);
    }
  });

  // notification event
  this.socket.on(EVENT_NOTIFICATION, function(msg){
    try {
      if (msg.status == STATUS_SUCCESS) {

        if (typeof that.callbacks.notification === "function") {
          that.callbacks.notification(msg);
        }
      }
    }
    catch(e){
      console.log(EVENT_NOTIFICATION, e);
    }
  });

  // new task event
  this.socket.on(EVENT_NEW_TASK, function(msg){
    try {
      if (msg.status == STATUS_SUCCESS) {

        if (typeof that.callbacks.newTask === "function") {
          that.callbacks.newTask(msg);
        }
      }
    }
    catch(e){
      console.log(EVENT_NEW_TASK, e);
    }
  });
};

// socket join
SocketClient.prototype.join = function(data) {
  this.socket.emit(EVENT_JOIN, data);
};

// socket chat
SocketClient.prototype.send = function(data) {
  this.socket.emit(EVENT_CHAT, data);
};

// socket typing
SocketClient.prototype.typing = function(data) {
  this.socket.emit(EVENT_CHAT_TYPING, data);
};

// socket read
SocketClient.prototype.read = function(data) {
  this.socket.emit(EVENT_CHAT_READ, data);
};


// socket
var socket = new SocketClient();

// run create and join socket
$(document).ready(function() {
  // create socket
  let callbacks = {};

  if (typeof connected === "function") callbacks.connected = connected;
  if (typeof disconnected === "function") callbacks.disconnected = disconnected;
  callbacks.receive = function(msg) {
    if (typeof receive === "function") receive(msg);
    if (typeof addNewMessage === "function") addNewMessage(msg);
  };
  callbacks.notification = function(msg) {
    if (typeof notification === "function") notification(msg);
    if (typeof addNewNotification === "function") addNewNotification(msg);
  };
  if (typeof addNewTask === "function") callbacks.newTask = addNewTask;

  socket.setCallbacks(callbacks);

  // join to chat
  socket.join({
    api_token : api_token,
    room : (typeof socketRoom === "string")?socketRoom:null,
  });
});