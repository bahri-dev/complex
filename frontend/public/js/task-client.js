
// task client class
const TaskClient = function() {
  this.newTasks = [];
};

// task element nodes
TaskClient.ELEMENT_TASK = ".job-listing";

// task list element nodes
TaskClient.ELEMENT_TASKS = ".compact-list-layout";

// new task alert element nodes
TaskClient.ELEMENT_NEW_ALERT = "#button-new-task-alert";


// get task template
TaskClient.prototype.taskTemplate = function(data) {
  let domHref, domLocation, domOffers, domStatus;

  if (typeof posterId === "string" && posterId == data.poster_id) domHref = BASE_URL + '/my-tasks/' + data.slug;
  else domHref = BASE_URL + '/tasks/' + data.slug;
	if (data.where == "InPerson") domLocation = '<li><i class="icon-material-outline-location-on"></i> '+data.location+'</li>';
	else domLocation = '<li><i class="icon-material-outline-language"></i> Remote</li>';
	if (data.offers > 1) domOffers = '<li><i class="icon-material-outline-bookmarks"></i> '+data.offers+' offers</li>';
	else if (data.offers == 1) domOffers = '<li><i class="icon-material-outline-bookmarks"></i> '+data.offers+' offer</li>';
  else domOffers = '';
  domStatus = (data.status == 'success')?'OPEN':'CLOSE';

	return `<a href="${domHref}" target="_blank" class="job-listing" data-id="${data.id}">
            <!-- Job Listing Details -->
            <div class="job-listing-details">
            <!-- Logo -->
            <div class="job-listing-company-logo">
              <img src="${BASE_URL}${data.poster_avatar}" alt="">
            </div>
            <!-- Details -->
            <div class="job-listing-description">
              <h3 class="job-listing-title">${data.title}</h3>
              <!-- Job Listing Footer -->
              <div class="job-listing-footer">
              <ul>
                <li><i class="icon-line-awesome-user"></i> ${data.poster_name} <div class="verified-badge" title="Verified Employer" data-tippy-placement="top"></div></li>
                ${domLocation}
                <li><i class="icon-feather-calendar"></i> ${data.date_time}</li>
              </ul>
              </div>
              <!-- Job Listing Footer -->
              <div class="job-listing-footer">
              <ul>
                <li style="color: #28b661;"><i class="icon-material-outline-business-center"></i> ${data.status}</li>
                ${domOffers}
              </ul>
              </div>
            </div>
            <!-- Bookmark -->
            <span class="job-list-item-amount-dollar">$${data.amount}</span>
            </div>
          </a>`;
};

// get tasks from API
TaskClient.prototype.getTasksFromAPI = function(page, next) {
  let that = this;
	api.send({
		data : $("#search-form").serialize()+'&page='+page,
		path : '/api/tasks',
		success : function(data) {
			that.refreshTasksList(data);
			next(data);
		},
		error : function(err) {
			console.log("api is failed.", err);
		}
	});
};

// refresh tasks list
TaskClient.prototype.refreshTasksList = function(datas) {
  if (!datas.tasks) return;
  let that = this;
	$(TaskClient.ELEMENT_TASK).remove();

	// create elements
	datas.tasks.forEach(data => {
    $(TaskClient.ELEMENT_TASKS).append(that.taskTemplate(data));
	});
};

// refresh tasks filter
TaskClient.prototype.refreshTasksFilter = function() {
	if ($(".notify-box").length) {
		let type, location, city, distance, price, prices, minPrice, maxPrice, available, filterDistance, filterPrice, filterType;
		
		type = $('[name="post_type"]:checked').val();
		location = $('[name="post_suburb"]').val();
		city = location.split(',')[0];
		distance = $('[name="post_distance"]').val();
		price = $('[name="post_price"]').val();
		prices = price.split(',');
		minPrice = $('[name="post_price"]').attr("data-slider-min");
		maxPrice = $('[name="post_price"]').attr("data-slider-max");
		available = $('input[name="post_available"]:checked').val();
		
		if (type == "all") {
			filterDistance = "" + distance + "km " + city + " & remotely";
		}
		else if (type == "inperson") {
			filterDistance = "" + distance + "km " + city;
		}
		else if (type == "remotely") filterDistance = "Remote tasks only";
		if (prices.length == 2 && (prices[0] > minPrice || prices[1] < maxPrice)) {
			filterPrice = "$" + prices[0] + " - $" + prices[1];
		}
		else filterPrice = "Any price";
		if (available == "on") filterType = "Available tasks only";
		else filterType = "Task type";

		$("#job-filter-distance").text(filterDistance);
		$("#job-filter-price").text(filterPrice);
		$("#job-filter-type").text(filterType);
	}
};

// reload tasks list from new tasks
TaskClient.prototype.refreshTasksNew = function() {
  let that = this;
  if (that.newTasks.length > 0) {
    let totalCount = (typeof tasksPerPage !== "undefined") ? tasksPerPage : 10;
    let totalDomList = [];

    $(TaskClient.ELEMENT_TASK).each(function() {
      totalDomList.unshift($(this).clone());
    });

    that.newTasks.forEach(t => {
      totalDomList.push(that.taskTemplate(t));
    });

    totalDomList = totalDomList.slice(-totalCount);

    $(TaskClient.ELEMENT_TASK).remove();

    // create elements
    totalDomList.forEach(elm => {
      $(TaskClient.ELEMENT_TASKS).prepend(elm);
    });

    that.newTasks = [];
  }
};

// handle page callback
var handlePage = function(page, next) {
	taskClient.getTasksFromAPI(page, function(data) {
		next({
			status : 'success',
			totalPage : data.totalPage,
			currentPage : data.currentPage,
		});
	});
};

// add task alarms
var addNewTask = function(msg) {
  if ($(TaskClient.ELEMENT_NEW_ALERT).length) {
    taskClient.newTasks.push(msg);
    if (taskClient.newTasks.length > 0) {
      $(TaskClient.ELEMENT_NEW_ALERT + ' span').text(taskClient.newTasks.length);
      if (!$(TaskClient.ELEMENT_NEW_ALERT).hasClass("active")) $(TaskClient.ELEMENT_NEW_ALERT).addClass("active");
    }
  }
};

// clear task alarms
var clearNewTask = function() {
  if ($(TaskClient.ELEMENT_NEW_ALERT).length) {
    taskClient.refreshTasksNew();
    if ($(TaskClient.ELEMENT_NEW_ALERT).hasClass("active")) $(TaskClient.ELEMENT_NEW_ALERT).removeClass("active");
  }
};


// socket
// socket room
socketRoom = ROOM_TASK;

// api
api.setType('GET');

// task client
var taskClient = new TaskClient();


$(document).ready(function() {
  
  // search button clicked action
  $(document).on('click', '#search-button', function() {
    taskClient.getTasksFromAPI(1, function(data) {
      taskClient.refreshTasksFilter();
      pageClient.totalPage = data.totalPage;
      pageClient.currentPage = data.currentPage;
      pageClient.refresh();
    });
  });

  // new alert button clicked action
  $(document).on('click', TaskClient.ELEMENT_NEW_ALERT, function() {
    clearNewTask();
  });

  // reload via pagination
  if (typeof pageClient !== "undefined") pageClient.reload();

  // clear new tasks alarm
  clearNewTask();

});