
// chat client class
const ChatClient = function() {
  // parameters
  this.user_id = null;
  this.is_online = false;
  this.email = "";
  this.name = "";
  this.avatar = '';
  this.last_msg = "";
  this.last_msg_at = null;
  this.unread_msg_count = 0;
  this.is_me = false;
  this.messages = [];
  this.is_show_user = false;
  this.is_show_msg = false;
  this.offer = {};
};

// static constants of chat client
ChatClient.PREFFIX_USER = "chat-user-";

// users element nodes
ChatClient.ELEMENT_USERS = "#users-list";

// chats element nodes
ChatClient.ELEMENT_CHATS = "#chats-list";

// chat content element nodes
ChatClient.ELEMENT_CHAT = "#chat-content";

// chat content element nodes
ChatClient.ELEMENT_AREA = ".chat-area";

// last message cutting length
ChatClient.LAST_MSG_CUT = 30;

// active message class name
ChatClient.ACTIVE_STATUS = "active-message";

// online status class name
ChatClient.ONLINE_AVATAR = "status-online";

// offline status class name
ChatClient.OFFLINE_AVATAR = "status-offline";

// chat right class name
ChatClient.CHAT_RIGHT = "me";

// find user of users list
ChatClient.findUserById = function(id) {
  return users.find(u => u.user_id == id);
};

// is active
ChatClient.prototype.isActive = function() {
  return (receiver != null && receiver.user_id == this.user_id);
}

// get last message
ChatClient.prototype.getLastMsg = function() {
  if (this.messages.length > 0) return this.messages[this.messages.length-1];
  else return null;
}

// user template
ChatClient.prototype.userTemplate = function(elementId) {
  const name = this.name, 
    number = this.unread_msg_count, 
    avatar = this.avatar,
    is_online = this.is_online;

  let newOtherId, numberSpin, online, last, time;
  newOtherId = elementId.replace(ChatClient.PREFFIX_USER, '');
  if (number > 0) numberSpin = `<div class="badge">${number}</div>`;
  else numberSpin = `<div class="badge" hidden></div>`;
  active = (this.isActive())?ChatClient.ACTIVE_STATUS:'';
  if (is_online) online = ChatClient.ONLINE_AVATAR;
  else online = ChatClient.OFFLINE_AVATAR;
  if (this.last_msg.length < ChatClient.LAST_MSG_CUT) last = this.last_msg;
  else last = this.last_msg.substr(0, ChatClient.LAST_MSG_CUT) + "...";
  time = this.last_msg_at.dateOrTime();

  return `<li class="chat-user ${active}" id="${elementId}">
            <a class="" href="#${newOtherId}">
              <div class="message-avatar">
                <i class="status-icon avatar-status ${online}"></i>
                <img src="${BASE_URL}${avatar}" alt="" />
              </div>
              <div class="message-by">
                <div class="message-by-headline">
                  <h5>${name}</h5>
                  <span class="time">${time}</span>
                </div>
                <p class="info-text">${last}</p>
              </div>
              ${numberSpin}
            </a>
          </li>`;
};
 
// chat template
ChatClient.prototype.chatTempate = function(msgs=[], right=false, showAvatar=true) {
  let avatar;
  if (right) avatar = me.avatar;
  else avatar = this.avatar;

  let chatText = msgs.map(c => `<p class="chat-text">${c.replace(/(?:\r\n|\r|\n)/g, '<br />')}</p>`).join('');
  right = (right)?ChatClient.CHAT_RIGHT:'';
  let avatarHidden = (showAvatar)?'':'hidden';

  const timeTemplate = `<!-- Time Sign -->
                        <div class="message-time-sign">
                          <span >28 June, 2019</span>
                        </div>`;

  const indicatorTemplate = `<div class="message-bubble">
                              <div class="message-bubble-inner">
                                <div class="message-avatar"><img src="${avatar}" alt="" /></div>
                                <div class="message-text">
                                  <!-- Typing Indicator -->
                                  <div class="typing-indicator">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                  </div>
                                </div>
                              </div>
                              <div class="clearfix"></div>
                            </div>`;                        

  return `<div class="message-bubble chat ${right}">
            <div class="message-bubble-inner">
              <div class="message-avatar chat-avatar" ${avatarHidden}>
                <img src="${BASE_URL}${avatar}" alt="" />
              </div>
              <div class="message-text chat-body">
                ${chatText}
              </div>
            </div>
            <div class="clearfix"></div>
          </div>`;
};

// update chat
ChatClient.prototype.updateChat = function(content, is_send, created_at=null) {

  created_at = new DateClient(created_at);

  if (this.is_show_msg) {
    // add a message to chat client
    this.messages.push({ content, is_send, created_at });
  }
  
  if (this.isActive()) {
    // update last message
    this.last_msg = content;
    this.last_msg_at = created_at;

    // clear unread message count
    this.unread_msg_count = 0;
  }
  else if (!is_send) {
    // increase unread messge count
    this.unread_msg_count ++;
  }
};

// show user
ChatClient.prototype.showUser = function() {

  const $parent = $(ChatClient.ELEMENT_USERS),
    elmId = ChatClient.PREFFIX_USER + this.user_id,
    $avatarElm = $("#" + elmId + " .avatar-status"),
    $badgeElm = $("#" + elmId + " .badge"),
    $infoElm = $("#" + elmId + " .info-text"),
    $timeElm = $("#" + elmId + " .time");

  if (this.is_show_user) {
    // update user template
    // active
    if (this.isActive()) {
      $(ChatClient.ELEMENT_USERS + " .chat-user").removeClass(ChatClient.ACTIVE_STATUS);
      $("#" + elmId).addClass(ChatClient.ACTIVE_STATUS);
    }
    else $("#" + elmId).removeClass(ChatClient.ACTIVE_STATUS);
    
    // online - avatar
    if (this.is_online) {
      $avatarElm.addClass(ChatClient.ONLINE_AVATAR);
      $avatarElm.removeClass(ChatClient.OFFLINE_AVATAR);
    }
    else {
      $avatarElm.removeClass(ChatClient.ONLINE_AVATAR);
      $avatarElm.addClass(ChatClient.OFFLINE_AVATAR);
    }

    // unread - badge
    if (this.unread_msg_count > 0) $badgeElm.removeAttr('hidden');
    else $badgeElm.attr('hidden', 'hidden');
    $badgeElm.text(this.unread_msg_count);

    // last message
    if (this.isActive()) {
      let last, time;
      if (this.last_msg.length < ChatClient.LAST_MSG_CUT) last = this.last_msg;
      else last = this.last_msg.substr(0, ChatClient.LAST_MSG_CUT) + "...";
      time = this.last_msg_at.dateOrTime();
      $infoElm.text(last);
      $timeElm.text(time);
    }

    // show receiver
    if (this.isActive()) {
      // name & email
      $("#receiver-name").text(receiver.name);
      $("#receiver-email").text(receiver.email);
      // check if offer is not empty
      if (receiver && typeof receiver.offer.task_slug === "string" && typeof BASE_URL === "string") {
        $("#receiver-accept-offer").attr('href', 
          BASE_URL + '/my-tasks/' + receiver.offer.task_slug + '?offer=' + receiver.offer.id);
        $("#receiver-accept-offer").attr('title', receiver.offer.task_title);
        $("#receiver-accept-offer").removeAttr('hidden');
      }
      else {
        $("#receiver-accept-offer").attr('href', '');
        $("#receiver-accept-offer").attr('title', '');
        $("#receiver-accept-offer").attr('hidden', 'hidden');
      }
      // avatar
      $("#receiver-avatar").attr('src', receiver.avatar);
      if (receiver.is_online) {
        $("#receiver-avatar").closest("span").removeClass(ChatClient.OFFLINE_AVATAR);
        $("#receiver-avatar").closest("span").addClass(ChatClient.ONLINE_AVATAR);
      }
      else{
        $("#receiver-avatar").closest("span").addClass(ChatClient.OFFLINE_AVATAR);
        $("#receiver-avatar").closest("span").removeClass(ChatClient.ONLINE_AVATAR);
      }
    }
  }
  else {
    // create & add user template
    if (typeof appendOrRemoveDiv === "function") appendOrRemoveDiv($parent, this.userTemplate(elmId));

    this.is_show_user = true;
  }
};

// show chat
ChatClient.prototype.showChat = function(is_clear) {

  const $parent = $(ChatClient.ELEMENT_CHATS);

  // update chat panel
  if (is_clear) {  
    // clear chat panel & other users' chats
    $parent.html('');

    if (this.messages.length > 0) {
      let tempGroup = [], tempIsSend = null;

      this.messages.forEach(c => {
        // show message
        /* if (tempIsSend === null || tempIsSend == c.is_send) {
          tempGroup.push(c.content);
        }
        else {
          appendOrRemoveDiv($parent, this.chatTempate(tempGroup, tempIsSend));
          tempGroup = [c.content];
        } */
        if (tempIsSend !== null && tempIsSend == c.is_send) {
          appendOrRemoveDiv($parent, this.chatTempate([c.content], c.is_send, false));  // hidden avatar
        }
        else {
          appendOrRemoveDiv($parent, this.chatTempate([c.content], c.is_send, true));  // show avatar
        }

        tempIsSend = c.is_send;
      });

      // appendOrRemoveDiv($parent, this.chatTempate(tempGroup, tempIsSend));
    }
  }
  else {
    // add latest message to chat panel
    let newMsg = this.getLastMsg();
    
    if (newMsg) {
      // check exist last message
      let isNew = true;
      const $lastChatElm = $(ChatClient.ELEMENT_CHATS + " .chat:last");

      if ($lastChatElm.length > 0) {
        let lastElmClasses = $lastChatElm.attr('class').split(" ");
        let lastIsSend = (lastElmClasses.indexOf(ChatClient.CHAT_RIGHT) > -1);
        isNew = (lastIsSend != newMsg.is_send);
      }

      /* if (isNew) {
        // create new chat template
        appendOrRemoveDiv($parent, this.chatTempate([newMsg.content], newMsg.is_send));
      }
      else {
        // add to last chat template
        let lastChatHtml = $lastChatElm.find(".chat-body").html();
        lastChatHtml = lastChatHtml + `<p class="chat-text">${newMsg.content}</p>`;
        $lastChatElm.find(".chat-body").html(lastChatHtml);
      } */
      if (isNew) {
        // create new chat template
        appendOrRemoveDiv($parent, this.chatTempate([newMsg.content], newMsg.is_send, true));
      }
      else {
        // add to last chat template
        appendOrRemoveDiv($parent, this.chatTempate([newMsg.content], newMsg.is_send, false));
      }

    }
  }

  // scroll to bottom animation
  $(ChatClient.ELEMENT_AREA).animate({ scrollTop: $(ChatClient.ELEMENT_AREA).prop("scrollHeight")}, 1000);
};

// choose receiver
ChatClient.prototype.chooseReceiver = function() {

  if (this.isActive()) return ;

  // select this as receiver
  receiver = this;

  if (!this.is_show_msg) {
    this.is_show_msg = true;

    // get chats using api
    get_chat(this);
  }
  else {
    // update last message
    if (this.getLastMsg()) {
      this.last_msg = this.getLastMsg().content;
      this.last_msg_at = this.getLastMsg().created_at;
    }

    // clear unread message count
    this.unread_msg_count = 0;

    // show chat & user panel
    this.showChat(true);
    this.showUser();

    // read chats using api
    read_chat(this);
  }

  // clear new message alarms
  if (typeof clearNewMessage === "function") {
    clearNewMessage(this.user_id);
  }

};


// socket
// socket room
socketRoom = ROOM_MESSAGE;

// api
api.setType('GET');

// my email, password, name - me client
var me = new ChatClient();
me.is_me = true;

// user list - clients
var users = [];

// receiver - client
var receiver = null;

// socket callbacks
var connected = function(msg) {
  
  let user = ChatClient.findUserById(msg.user.user_id);

  if (user) {
    user.is_online = msg.user.is_online;
    user.showUser();
  }
};
var disconnected = function(msg) {
  
  let user = ChatClient.findUserById(msg.user.user_id);

  if (user) {
    user.is_online = msg.user.is_online;
    user.showUser();
  }
};
var receive = function(msg) {

  if (msg.receiver != me.user_id) return;
  
  let user = ChatClient.findUserById(msg.sender);

  if (user) {
    // update chat
    user.updateChat(msg.message, false);

    // show user
    user.showUser();
    
    if (user.isActive()) {
      // show chat
      user.showChat(false);

      // read chat
      read_chat(user);
    }
  }
};


// loading
var loading = function(){

  if (!user_id || !user_email || !api_token) return;

  // get my email & password
  // update me client
  me.user_id = user_id;
  me.email = user_email;
  me.name = user_name;
  me.avatar = user_avatar;

  // update my panel
  $("#my-name").text(me.name);
  $("#my-email").text(me.email);
  $("#my-avatar").attr('src', me.avatar);
  $("#my-avatar").closest("span").removeClass('avatar-offline');
  $("#my-avatar").closest("span").addClass('avatar-online');

  $(ChatClient.ELEMENT_USERS).html('');

  // create clients
  users = [];

  user_friends.forEach(u => {
    // create new client
    let user = new ChatClient();
    user.user_id = u.id;
    user.email = u.email;
    user.name = u.name;
    user.avatar = u.avatar;

    users.push(user);
  });

  // get chat status of me
  api.send({
    path : '/api/messages/status',
    success : function(result1) {
      // create & update clients

      result1.forEach(u => {
        // update client
        let user = ChatClient.findUserById(u.id);

        if (user) {
          user.is_online = u.is_online;
          user.unread_msg_count = u.unread;
          user.last_msg = u.last_msg;
          user.last_msg_at = new DateClient(u.last_at);
        }

        user.showUser();
      });
      // console.log(users, me);

      // get offer status of me
      get_offers();

      // get selected user from hash
      let realHash = new HashClient();
      let selectedUser = realHash.get('user');
      if (selectedUser) {
        let chatUser = ChatClient.findUserById(selectedUser);
        if (chatUser) {
          // click selected user
          $("#" + ChatClient.PREFFIX_USER + selectedUser).click();
        }
      }
    }
  });

};

// get chats between me and user using api
var get_chat = function(user) {

  // clear all messages
  user.messages = [];

  // get messages from api
  api.send({
    path : '/api/messages/friend/' + user.user_id,
    data : {
      read : true
    },
    success : function(result) {
      // update chats
      result.forEach(c => {
        // update chat one by one
        user.updateChat(c.content, c.is_send, c.created_at);
      });

      // update last message
      if (user.getLastMsg()) {
        user.last_msg = user.getLastMsg().content;
        user.last_msg_at = user.getLastMsg().created_at;
      }

      // show chat & user panel
      user.showChat(true);
      user.showUser();
    }
  });

};

// read chat
var read_chat = function(user) {

  api.send({
    type : 'POST',
    path : '/api/messages/read/' + user.user_id,
  });

};
  
// enter chat
var enter_chat = function(){
  // submit text message without reload/refresh the page
  let content = $(ChatClient.ELEMENT_CHAT).val();

  if (receiver != null) {
    // socket chat send
    socket.send({
      receiver : receiver.user_id,
      content : content
    });

    receiver.updateChat(content, true);
    receiver.showChat(false);
    receiver.showUser();

    $(ChatClient.ELEMENT_CHAT).val('');
    $(ChatClient.ELEMENT_CHAT).css('height', 48);
  }
  else {
    alert("You must select the receiver.");
  }

};
  
// is typing
var typing_now = function() {
  // TODO
};

// get status of offers
var get_offers = function() {

  // get offers from api
  api.send({
    path : '/api/offers/status',
    success : function(result) {

      result.forEach(r => {
        if (r.offers.length > 0) {
          // update client
          let user = ChatClient.findUserById(r.user_id);

          if (user) {
            user.offer = {
              id : r.offers[0].id,
              task_slug : r.offers[0].task_slug,
              task_title : r.offers[0].task_title,
            };
          }
        }
      });

    },
  });

};

$(document).ready(function() {
    
  // select user
  $(ChatClient.ELEMENT_USERS).delegate(".chat-user", "click", function() {
    
    const newOtherId = $(this).attr('id').replace(ChatClient.PREFFIX_USER, '');
    const newOther = ChatClient.findUserById(newOtherId);
    if (newOther != null) newOther.chooseReceiver();
  });

  // shift + enter key down
  $(document).on("keydown", ChatClient.ELEMENT_CHAT, function(event) {
    if (event.keyCode == 13) {        
      if(event.shiftKey){
        event.preventDefault();
        enter_chat();
      }
    }
  });

  // initialize loading
  loading();

  // clear new messages alarm
  if (typeof clearNewMessage === "function") clearNewMessage();

});